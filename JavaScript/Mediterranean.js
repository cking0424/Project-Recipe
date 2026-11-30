/* Mediterranean.js

   - Favorite / Remove buttons work without reloading the page (fetch + JSON).
   - After each click the buttons, the "My Favorites" list and its counter are
     updated from the server's answer, and a short notice is shown.
   - If JavaScript or the request fails, the form is submitted normally, so the
     page still works exactly like a plain PHP form. */
(function () {
    'use strict';

    var LABEL_ADD = '\u2661 Favorite';
    var LABEL_REMOVE = '\u2665 Remove';
    var NOTICE_MS = 4000;
    var noticeTimer = null;

    function find(selector) {
        return document.querySelector(selector);
    }

    /* Show a message in the live region, then clear it after a few seconds. */
    function showNotice(type, message) {
        var area = find('#noticeArea');
        if (!area) { return; }

        clearTimeout(noticeTimer);
        area.textContent = '';

        var note = document.createElement('p');
        note.className = 'Notice ' + (type === 'success' ? 'success' : 'error');
        note.textContent = message;
        area.appendChild(note);

        noticeTimer = setTimeout(function () {
            area.textContent = '';
        }, NOTICE_MS);
    }

    /* Make one favorite form show "Favorite" or "Remove". */
    function setFormState(form, isFav) {
        var action = form.querySelector('input[name="fav_action"]');
        var button = form.querySelector('.FavButton');

        if (action) { action.value = isFav ? 'remove' : 'add'; }
        if (button) {
            button.textContent = isFav ? LABEL_REMOVE : LABEL_ADD;
            button.classList.toggle('is-favorited', isFav);
        }
    }

    /* Keep the three meal cards in step with the server's answer. */
    function syncMealCards(course, dishId, isFav) {
        var forms = document.querySelectorAll('.CardContainer .FavForm');
        Array.prototype.forEach.call(forms, function (form) {
            if (form.dataset.course === course && Number(form.dataset.dish) === Number(dishId)) {
                setFormState(form, isFav);
            }
        });
    }

    function handleFavoriteSubmit(event) {
        var form = event.target;
        if (!form.classList || !form.classList.contains('FavForm')) { return; }
        if (!window.fetch || !window.FormData) { return; }   /* old browser: normal submit */

        event.preventDefault();

        var button = form.querySelector('.FavButton');
        if (button) { button.disabled = true; }

        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'fetch' },
            credentials: 'same-origin'
        })
            .then(function (response) {
                if (!response.ok) { throw new Error('HTTP ' + response.status); }
                return response.json();
            })
            .then(function (data) {
                showNotice(data.type, data.message);
                syncMealCards(data.course, data.dishId, data.isFav);

                var body = find('#favoritesBody');
                if (body && typeof data.favoritesHtml === 'string') {
                    body.innerHTML = data.favoritesHtml;
                }

                var count = find('#favCount');
                if (count) { count.textContent = data.count; }

                if (button) { button.disabled = false; }
            })
            .catch(function () {
                /* Something went wrong (e.g. the server sent HTML, not JSON):
                   do it the old way so the click still works. */
                form.submit();
            });
    }

    /* One listener on the document so it also covers cards that were added
       to the favorites list after the page loaded. */
    document.addEventListener('submit', handleFavoriteSubmit);

    /* Give feedback while a new meal is being picked. */
    var randomizeForm = find('.Controls form');
    if (randomizeForm) {
        randomizeForm.addEventListener('submit', function () {
            var button = randomizeForm.querySelector('button');
            if (button) {
                button.disabled = true;
                button.textContent = 'Picking\u2026';
            }
        });
    }
}());
