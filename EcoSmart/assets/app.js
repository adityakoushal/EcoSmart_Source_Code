document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("reportForm");
  if (form) {
    form.addEventListener("submit", (event) => {
      const location = form.querySelector('[name="location"]').value.trim();
      const description = form.querySelector('[name="description"]').value.trim();
      if (!location || !description) {
        event.preventDefault();
        alert("Please complete the location and description.");
      }
    });
  }
});