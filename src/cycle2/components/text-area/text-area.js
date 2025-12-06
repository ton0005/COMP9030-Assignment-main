export function initTextareaCounter(textareaId, counterId) {
  const notes = document.getElementById(textareaId);
  const charCount = document.getElementById(counterId);

  if (!notes || !charCount) return;

  const updateCount = () => {
    charCount.textContent = `${notes.value.length}/${notes.maxLength}`;
  };

  notes.addEventListener('input', updateCount);
  updateCount();
}
