document.addEventListener('DOMContentLoaded', () => {
 const input=document.getElementById('photoInput'), zone=document.getElementById('dropZone'), grid=document.getElementById('previewGrid');
 if(!input||!zone||!grid)return;
 const message=document.getElementById('selectionMessage');
 let selected=[];
 const validTypes=['image/jpeg','image/png','image/webp'];
 const render=()=>{
   grid.innerHTML='';
   selected.forEach((file,index)=>{
     const item=document.createElement('div');item.className='preview-item';
     const img=document.createElement('img');img.src=URL.createObjectURL(file);img.alt=file.name;
     const remove=document.createElement('button');remove.type='button';remove.textContent='×';remove.setAttribute('aria-label','Remove '+file.name);
     remove.addEventListener('click',()=>{selected.splice(index,1);syncInput();render()});
     item.append(img,remove);
     const name=document.createElement('small');name.className='preview-name';name.textContent=file.name;item.append(name);
     grid.append(item);
   });
   message.textContent=selected.length?`${selected.length} photo(s) selected.`:'No photos selected yet.';
 };
 const syncInput=()=>{const dt=new DataTransfer();selected.forEach(f=>dt.items.add(f));input.files=dt.files};
 const addFiles=files=>{
   const problems=[];
   [...files].forEach(file=>{
     if(!validTypes.includes(file.type)){problems.push(`${file.name}: use JPG, PNG or WEBP.`);return}
     if(file.size>5*1024*1024){problems.push(`${file.name}: larger than 5 MB.`);return}
     if(selected.some(f=>f.name===file.name&&f.size===file.size))return;
     if(selected.length>=10){problems.push('Maximum 10 photos per upload.');return}
     selected.push(file);
   });
   syncInput();render();
   if(problems.length)message.textContent=problems.join(' ');
 };
 input.addEventListener('change',e=>addFiles(e.target.files));
 zone.addEventListener('click',e=>{if(e.target===zone||e.target.closest('span,strong,small'))input.click()});
 zone.addEventListener('dragover',e=>{e.preventDefault();zone.classList.add('dragging')});
 zone.addEventListener('dragleave',()=>zone.classList.remove('dragging'));
 zone.addEventListener('drop',e=>{e.preventDefault();zone.classList.remove('dragging');addFiles(e.dataTransfer.files)});
 const form=document.getElementById('uploadForm');
 if(form)form.addEventListener('submit',e=>{
   if(!selected.length){e.preventDefault();message.textContent='Please select at least one valid photo.'}
 });
});