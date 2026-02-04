// Basic interactivity for button clicks (e.g., alert for demonstration)
document.querySelectorAll('.specialty-btn').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        const specialty = this.textContent;
        alert(`You selected: ${specialty}`);
        // Here you could add navigation logic, e.g., window.location.href = /${specialty.toLowerCase()};
    });
});