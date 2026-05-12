<script>
function _showPanel(bdId,pnId){
    const bd=document.getElementById(bdId),pn=document.getElementById(pnId);
    bd.style.display='block';pn.style.display='block';
    requestAnimationFrame(()=>requestAnimationFrame(()=>{
        bd.style.opacity='1';pn.style.opacity='1';
        pn.style.transform='translate(-50%,-50%) scale(1)';
        pn.style.transition='opacity .35s ease,transform .4s cubic-bezier(.16,1,.3,1)';
    }));
    document.body.style.overflow='hidden';
}
function _hidePanel(bdId,pnId){
    const bd=document.getElementById(bdId),pn=document.getElementById(pnId);
    bd.style.opacity='0';pn.style.opacity='0';
    pn.style.transform='translate(-50%,-56%) scale(.93)';
    setTimeout(()=>{bd.style.display='none';pn.style.display='none';pn.style.transition='';document.body.style.overflow='';},300);
}
function selectCard(val,hiddenId,passId,failId,passLabelId,failLabelId){
    document.getElementById(hiddenId).value=val;
    const passEl=document.getElementById(passId),failEl=document.getElementById(failId);
    const passLbl=document.getElementById(passLabelId),failLbl=document.getElementById(failLabelId);
    passEl.style.background='#F0FDF4';passEl.style.borderColor='#BBF7D0';if(passLbl)passLbl.style.color='#059669';
    failEl.style.background='#FFF5F5';failEl.style.borderColor='#FECACA';if(failLbl)failLbl.style.color='#DC2626';
    if(val==='pass'||val==='fit'){passEl.style.background='#059669';passEl.style.borderColor='#059669';if(passLbl)passLbl.style.color='#fff';}
    else{failEl.style.background='#DC2626';failEl.style.borderColor='#DC2626';if(failLbl)failLbl.style.color='#fff';}
}
document.addEventListener('keydown',e=>{if(e.key==='Escape')document.querySelectorAll('[id$="-bd"]').forEach(bd=>{const pn=document.getElementById(bd.id.replace('-bd','-panel'));if(pn)_hidePanel(bd.id,pn.id);});});
</script>
