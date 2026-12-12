document.getElementById('burger').onclick=()=>document.getElementById('menu').classList.toggle('open');

const row=document.getElementById('deals-row');
const step=()=>row.querySelector('.deal').offsetWidth+16;
const dir=getComputedStyle(row).direction==='rtl'?-1:1;
document.getElementById('next').onclick=()=>row.scrollBy({left:dir*step()});
document.getElementById('prev').onclick=()=>row.scrollBy({left:-dir*step()});

document.querySelectorAll('.heart').forEach(h=>h.onclick=()=>h.classList.toggle('on'));

document.getElementById('searchForm').onsubmit=e=>{
 e.preventDefault();
 const w=document.getElementById('where').value.trim(),a=document.getElementById('cin').value,b=document.getElementById('cout').value,m=document.getElementById('searchMsg');
 if(!w){m.textContent='لطفاً یک مقصد وارد کنید.';return}
 if(a&&b&&b<a){m.textContent='تاریخ خروج باید بعد از تاریخ ورود باشد.';return}
 m.textContent='در حال جستجوی سفر به '+w+'…';
};

document.getElementById('newsForm').onsubmit=e=>{
 e.preventDefault();
 document.getElementById('newsMsg').textContent='عضویت انجام شد! آخرین پیشنهادها را در صندوق ورودی خود بررسی کنید.';
 e.target.reset();
};

document.getElementById('where').oninput=e=>{
 const q=e.target.value.trim();
 document.querySelectorAll('.deal').forEach(d=>d.style.display=d.textContent.includes(q)?'':'none');
};
