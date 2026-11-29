// Era Boss tasks are checked by progress.php, never by client-side answer comparisons.
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".task-answer-form").forEach((form) => {
        const answerInput = form.querySelector('input[name="answer"]');
        if (!answerInput) return;

        answerInput.addEventListener("input", () => answerInput.setCustomValidity(""));
        form.addEventListener("submit", (event) => {
            answerInput.value = answerInput.value.trim();
            if (answerInput.value) return;

            event.preventDefault();
            answerInput.setCustomValidity("Please enter an answer before submitting.");
            answerInput.reportValidity();
        });
    });
});
