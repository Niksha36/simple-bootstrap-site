document.addEventListener('DOMContentLoaded', function () {
    var yearItems = document.querySelectorAll('.year');
    for (var i = 0; i < yearItems.length; i++) {
        yearItems[i].textContent = new Date().getFullYear();
    }
});
