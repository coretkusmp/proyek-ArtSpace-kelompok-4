const tags = document.querySelectorAll('.tags ul li.tag');

function toggleTag(index){
   tags[index].classList.toggle('selected');
   syncTypesInputs();
}

function syncTypesInputs(){
   const container = document.getElementById('typesInputs');
   if (!container) return;
   container.innerHTML = '';
   tags.forEach(function(li){
      if (li.classList.contains('selected')) {
         const input = document.createElement('input');
         input.type = 'hidden';
         input.name = 'types[]';
         input.value = li.getAttribute('data-value') || li.textContent.trim();
         container.appendChild(input);
      }
   });
}

document.addEventListener('DOMContentLoaded', function(){
   syncTypesInputs();
   const form = document.getElementById('createForm') || document.querySelector('form[enctype="multipart/form-data"]');
   if (form) {
      form.addEventListener('submit', function(){
         syncTypesInputs();
      });
   }
});
