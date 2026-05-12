<?php

namespace App\Services;

use App\Models\Application;
use App\Models\JobPosition;
use App\Models\AssessmentResult;

class RankingService
{
    const WEIGHTS = ['experience'=>0.25,'education'=>0.20,'assessment'=>0.25,'interview'=>0.30];
    const SKILL_BONUS_MAX = 10;

    public function calculateScore(Application $application): float
    {
        $user = $application->user;
        $job = $application->job;
        $education = $this->calculateEducationScore($user);
        $experience = $this->calculateExperienceScore($user);
        $assessment = $this->calculateAssessmentScore($application);
        $interview = $this->calculateInterviewScore($application);
        $skillMatch = $this->calculateSkillMatchScore($user, $job);
        $base = ($experience * self::WEIGHTS['experience']) + ($education * self::WEIGHTS['education']) + ($assessment * self::WEIGHTS['assessment']) + ($interview * self::WEIGHTS['interview']);
        $skillBonus = ($skillMatch / 100) * self::SKILL_BONUS_MAX;
        return round(min(100, $base + $skillBonus), 2);
    }

    private function calculateEducationScore($user): float
    {
        $educations = $user->education;
        if ($educations->isEmpty()) return 0;
        $levelScores = ['sd'=>10,'smp'=>20,'sma'=>35,'diploma'=>50,'d3'=>60,'s1'=>75,'s2'=>90,'s3'=>100];
        $max = 0;
        $highestEdu = null;
        foreach ($educations as $edu) {
            $score = $levelScores[$edu->education_level] ?? 0;
            if ($score > $max) { $max = $score; $highestEdu = $edu; }
        }
        $gpaBonus = ($highestEdu && $highestEdu->gpa) ? ($highestEdu->gpa / 4.0) * 10 : 0;
        return min(100, $max + $gpaBonus);
    }

    private function calculateExperienceScore($user): float
    {
        $experiences = $user->experiences;
        if ($experiences->isEmpty()) return 0;
        $totalMonths = 0;
        foreach ($experiences as $exp) {
            $end = $exp->is_current ? now() : $exp->end_date;
            if ($end && $exp->start_date) $totalMonths += $exp->start_date->diffInMonths($end);
        }
        $years = $totalMonths / 12;
        if ($years <= 0) return 0;
        if ($years < 1) return 15;
        if ($years < 2) return 30;
        if ($years < 3) return 50;
        if ($years < 5) return 65;
        if ($years < 8) return 80;
        if ($years < 10) return 90;
        return 100;
    }

    private function calculateAssessmentScore(Application $application): float
    {
        $results = AssessmentResult::whereHas('assessment', fn($q)=>$q->where('application_id',$application->id))->get();
        if ($results->isEmpty()) return 50;
        return $results->avg('percentage') ?? 50;
    }

    private function calculateInterviewScore(Application $application): float
    {
        $interviews = $application->interviews()->with('results')->get();
        if ($interviews->isEmpty()) return 50;
        $allResults = collect();
        foreach ($interviews as $iv) $allResults = $allResults->merge($iv->results);
        return $allResults->isEmpty() ? 50 : ($allResults->avg('total_score') ?? 50);
    }

    private function calculateSkillMatchScore($user, ?JobPosition $job): float
    {
        if (!$job) return 0;
        $jobSkills = $job->skills;
        if ($jobSkills->isEmpty()) return 50;
        $applicantSkills = $user->skills->pluck('skill_name')->map(fn($s)=>strtolower($s))->toArray();
        $matched = 0; $totalWeight = 0;
        foreach ($jobSkills as $js) {
            $weight = $js->is_mandatory ? 2 : 1;
            $totalWeight += $weight;
            if (in_array(strtolower($js->skill_name), $applicantSkills)) $matched += $weight;
        }
        return $totalWeight > 0 ? ($matched / $totalWeight) * 100 : 0;
    }

    public function calculateJobRankings(int $jobPositionId): void
    {
        $applications = Application::where('job_position_id', $jobPositionId)
            ->whereNotIn('status', ['withdrawn','rejected'])
            ->with(['user.education','user.experiences','user.skills','job.skills','interviews.results','assessments.result'])
            ->get();
        $scored = $applications->map(fn($app)=>['application'=>$app,'score'=>$this->calculateScore($app)])->sortByDesc('score')->values();
        foreach ($scored as $rank => $item) {
            $item['application']->update(['ranking_score'=>$item['score'],'ranking_position'=>$rank+1]);
        }
    }

    public function getScoreBreakdown(Application $application): array
    {
        $user = $application->user; $job = $application->job;
        $education = $this->calculateEducationScore($user);
        $experience = $this->calculateExperienceScore($user);
        $assessment = $this->calculateAssessmentScore($application);
        $interview = $this->calculateInterviewScore($application);
        $skillMatch = $this->calculateSkillMatchScore($user, $job);
        $total = ($experience * self::WEIGHTS['experience']) + ($education * self::WEIGHTS['education']) + ($assessment * self::WEIGHTS['assessment']) + ($interview * self::WEIGHTS['interview']);
        $skillBonus = ($skillMatch / 100) * self::SKILL_BONUS_MAX;
        return [
            'education_score'=>round($education,1),'experience_score'=>round($experience,1),
            'assessment_score'=>round($assessment,1),'interview_score'=>round($interview,1),
            'skill_match_score'=>round($skillMatch,1),'skill_bonus'=>round($skillBonus,1),
            'total_score'=>round(min(100,$total+$skillBonus),2),'weights'=>self::WEIGHTS,
        ];
    }
}
