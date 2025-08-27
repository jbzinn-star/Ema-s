document.addEventListener('DOMContentLoaded', () => {
  const input = document.getElementById('image');
  const prev = document.getElementById('preview');
  const prevImg = document.getElementById('previewImg');

  if (input) {
    input.addEventListener('change', () => {
      const file = input.files && input.files[0];
      if (!file) return;
      const url = URL.createObjectURL(file);
      prevImg.src = url;
      prev.classList.remove('hidden');
    });
  }
});