// Optional: Simple interactivity (e.g., smooth scroll or button feedback)
document.addEventListener('DOMContentLoaded', () => {
    const messageButton = document.querySelector('.message-button');

    if (messageButton) {
        messageButton.addEventListener('click', (e) => {
            // Optional: Add a small feedback effect
            messageButton.style.transform = 'scale(0.95)';
            setTimeout(() => {
                messageButton.style.transform = 'scale(1)';
            }, 150);

            // If you want to track clicks or show a message
            console.log('Send Message button clicked');
        });
    }
});