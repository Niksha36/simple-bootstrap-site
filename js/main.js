document.addEventListener('DOMContentLoaded', function () {
    var yearItems = document.querySelectorAll('.year');
    for (var i = 0; i < yearItems.length; i++) {
        yearItems[i].textContent = new Date().getFullYear();
    }

    var forms = document.querySelectorAll('.simple-form');
    for (var j = 0; j < forms.length; j++) {
        forms[j].addEventListener('submit', function (event) {
            event.preventDefault();
            alert('Форма пока не отправляется, потому что серверная часть ещё не подключена.');
        });
    }
});
