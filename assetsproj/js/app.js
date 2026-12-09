document.addEventListener('DOMContentLoaded', function () {

    // 1. Flash messages ("Task added.") fade out after 3 seconds
    document.querySelectorAll('.flash').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity .4s';
            el.style.opacity = '0';
            setTimeout(function () { el.remove(); }, 400);
        }, 3000);
    });

    // 2. My Tasks: search as you type (waits 400ms after you stop typing)
    var search = document.querySelector('.search input[name="q"]');
    if (search) {
        var timer;
        search.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(function () { search.form.submit(); }, 400);
        });
        // keep the cursor at the end after the page reloads
        if (search.value) {
            search.focus();
            search.setSelectionRange(search.value.length, search.value.length);
        }
    }

    // 3. Add Task: stop picking dates in the past (new tasks only)
    var due = document.querySelector('input[name="due_date"]');
    var isEditing = document.querySelector('input[name="task_id"]');
    if (due && !isEditing) {
        due.min = new Date().toISOString().slice(0, 10);
    }

});