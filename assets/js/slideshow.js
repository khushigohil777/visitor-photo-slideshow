(() => {
 const stage=document.getElementById('slideshow'),counter=document.getElementById('photoCounter');
 const seen=new Set();let slides=[],activeIndex=0,started=false,advanceTimer=null;
 const setCounter=()=>{counter.textContent=slides.length?`${activeIndex+1} / ${slides.length}`:'Waiting for photos'};
 const showEmpty=()=>{
   if(slides.length)return;
   stage.innerHTML='<div class="empty-state"><div class="empty-symbol">✧</div><h1>Welcome to Our Memories</h1><p>Photos shared by our visitors will appear here.</p><small>Waiting for the first photo…</small></div>';
   counter.textContent='Waiting for photos';
 };
 const activate=(next)=>{
   if(!slides.length)return;
   activeIndex=(next+slides.length)%slides.length;
   slides.forEach((slide,i)=>slide.img.classList.toggle('active',i===activeIndex));
   const old=stage.querySelector('.slide-caption');
   if(old)old.remove();
   const caption=document.createElement('div');caption.className='slide-caption';
   caption.textContent=slides[activeIndex].visitorName||'A shared memory';stage.append(caption);
   setCounter();
 };
 const addPhoto=photo=>{
   if(seen.has(Number(photo.id)))return;
   seen.add(Number(photo.id));
   const img=document.createElement('img');img.className='slide-image';
   img.src=window.PHOTO_BASE+encodeURIComponent(photo.filename);
   img.alt='Photo shared by '+photo.visitor_name;
   img.addEventListener('error',()=>{
     const idx=slides.findIndex(s=>s.id===Number(photo.id));
     if(idx>=0){slides[idx].img.remove();slides.splice(idx,1);if(activeIndex>=slides.length)activeIndex=0;if(slides.length)activate(activeIndex);else showEmpty()}
   });
   stage.append(img);
   slides.push({id:Number(photo.id),img,visitorName:photo.visitor_name});
   if(!started){started=true;activate(0);advanceTimer=setInterval(()=>activate(activeIndex+1),4500)}
   else if(slides.length===1)activate(0);
   else setCounter();
 };
 const poll=async()=>{
   try{
     const response=await fetch(window.SLIDESHOW_API,{cache:'no-store'});
     if(!response.ok)throw new Error('Slideshow feed unavailable');
     const data=await response.json();
     (data.photos||[]).forEach(addPhoto);
   }catch(error){console.warn(error)}
 };
 showEmpty();poll();setInterval(poll,2000);
})();