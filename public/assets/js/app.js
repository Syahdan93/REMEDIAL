// Toggle show/hide password
document.addEventListener('click', function(e){
  const btn = e.target.closest('[data-toggle="password"]');
  if(!btn) return;
  const input = btn.parentElement.querySelector('input[type="password"], input[type="text"]');
  if(!input) return;
  if(input.type === 'password'){ input.type='text'; btn.textContent='🙈'; }
  else { input.type='password'; btn.textContent='👁️'; }
});

// Preview image upload (profil)
const fotoInput = document.getElementById('foto');
if (fotoInput) {
  fotoInput.addEventListener('change', function(){
    const file = this.files && this.files[0];
    const img = document.getElementById('preview-img');
    if(file && img){
      img.src = URL.createObjectURL(file);
      img.style.display = 'block';
    }
  });
}

// Basic client-side validation highlight
document.querySelectorAll('form[novalidate]').forEach(form => {
  form.addEventListener('submit', e => {
    if(!form.checkValidity()){
      e.preventDefault();
      const firstInvalid = form.querySelector(':invalid');
      if(firstInvalid){ firstInvalid.focus(); }
    }
  });
});
