document.getElementById('burger').onclick=()=>document.getElementById('menu').classList.toggle('open');

const row=document.getElementById('deals-row');
const step=()=>row.querySelector('.deal').offsetWidth+16;
const dir=getComputedStyle(row).direction==='rtl'?-1:1;
document.getElementById('next').onclick=()=>row.scrollBy({left:dir*step()});
document.getElementById('prev').onclick=()=>row.scrollBy({left:-dir*step()});

document.querySelectorAll('.heart').forEach(h=>h.onclick=()=>h.classList.toggle('on'));

document.getElementById('where').oninput=e=>{
 const q=e.target.value.trim();
 document.querySelectorAll('.deal').forEach(d=>d.style.display=d.textContent.includes(q)?'':'none');
};
