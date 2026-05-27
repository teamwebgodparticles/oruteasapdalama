function toggleAttendees(element) {
    const moreAttendeesDiv = element.nextElementSibling;
    if (moreAttendeesDiv.style.display === 'none') {
        moreAttendeesDiv.style.display = 'block';
        element.textContent = '(- Less)';
    } else {
        moreAttendeesDiv.style.display = 'none';
        element.textContent = '+' + (element.dataset.count - 1) + ' more';
    }
}

// Attach count to the span for dynamic text
document.querySelectorAll('.more-attendees').forEach(div => {
    const span = div.previousElementSibling;
    const brTags = div.querySelectorAll('br');
    const numAttendeesInDiv = Math.ceil(brTags.length / 2);

    if (numAttendeesInDiv > 0) {
        span.dataset.count = numAttendeesInDiv + 1;
        span.textContent = '+' + numAttendeesInDiv + ' more';
    } else {
        span.style.display = 'none';
    }
});
