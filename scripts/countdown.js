// Countdown Timer for Time Capsule Messages
// This script handles the countdown display for locked messages

// Function to calculate and display countdown
function updateCountdown(element, unlockTimestamp) {
    const now = Math.floor(Date.now() / 1000); // Current time in seconds
    const difference = unlockTimestamp - now;
    
    // If time has passed, reload page to show unlocked state
    if (difference <= 0) {
        element.innerHTML = '<div class="countdown-display">🎉 Unlocked! Refreshing...</div>';
        setTimeout(() => {
            location.reload();
        }, 1000);
        return;
    }
    
    // Calculate time components
    const days = Math.floor(difference / (60 * 60 * 24));
    const hours = Math.floor((difference % (60 * 60 * 24)) / (60 * 60));
    const minutes = Math.floor((difference % (60 * 60)) / 60);
    const seconds = difference % 60;
    
    // Format display string
    let displayText = '';
    
    if (days > 0) {
        displayText = `${days}d ${hours}h ${minutes}m ${seconds}s`;
    } else if (hours > 0) {
        displayText = `${hours}h ${minutes}m ${seconds}s`;
    } else if (minutes > 0) {
        displayText = `${minutes}m ${seconds}s`;
    } else {
        displayText = `${seconds}s`;
    }
    
    // Update the display
    const displayElement = element.querySelector('.countdown-display');
    if (displayElement) {
        displayElement.textContent = displayText;
    }
}

// Initialize all countdown timers on the page
function initCountdowns() {
    // Find all elements with countdown class
    const countdownElements = document.querySelectorAll('.countdown, .countdown-large');
    
    countdownElements.forEach(element => {
        const unlockTimestamp = parseInt(element.getAttribute('data-unlock'));
        
        if (!unlockTimestamp) return;
        
        // Update immediately
        updateCountdown(element, unlockTimestamp);
        
        // Update every second
        setInterval(() => {
            updateCountdown(element, unlockTimestamp);
        }, 1000);
    });
}

// Run when DOM is fully loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCountdowns);
} else {
    // DOM already loaded
    initCountdowns();
}