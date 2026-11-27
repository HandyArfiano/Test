import './bootstrap.js';
document.addEventListener('submit',event=>{
 const button=event.submitter;
 if(!button || button.disabled)return;
 window.setTimeout(()=>{button.disabled=true;button.classList.add('opacity-60');button.textContent='Memproses…';},0);
});
