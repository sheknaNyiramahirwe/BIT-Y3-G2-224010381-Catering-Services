document.addEventListener('DOMContentLoaded', () => {
    const search = document.querySelector('#menu-search');
    const results = document.querySelector('#menu-results');
    const empty = document.querySelector('#menu-empty');
    if (!search || !results) return;

    let timer;
    search.addEventListener('input', () => {
        window.clearTimeout(timer);
        timer = window.setTimeout(async () => {
            try {
                const response = await fetch(`api/search_menus.php?q=${encodeURIComponent(search.value)}`, {
                    headers: { Accept: 'application/json' }
                });
                if (!response.ok) throw new Error('Menu search is unavailable.');
                const payload = await response.json();
                results.replaceChildren();
                payload.menus.forEach((menu) => {
                    const card = document.createElement('article');
                    card.className = 'menu-card';
                    const icon = document.createElement('div');
                    icon.className = 'menu-icon';
                    icon.setAttribute('aria-hidden', 'true');
                    icon.textContent = '✦';
                    const title = document.createElement('h2');
                    title.textContent = menu.name;
                    const description = document.createElement('p');
                    description.textContent = menu.description || '';
                    const price = document.createElement('strong');
                    price.className = 'price';
                    price.textContent = `RWF ${Number(menu.price_per_plate).toFixed(2)} / plate`;
                    const actions = document.createElement('div');
                    actions.className = 'actions';
                    const orderLink = document.createElement('a');
                    orderLink.className = 'button small';
                    orderLink.href = 'index.php?page=orders';
                    orderLink.textContent = 'Order this menu';
                    actions.append(orderLink);
                    if (payload.can_manage) {
                        const editLink = document.createElement('a');
                        editLink.href = `index.php?page=menus&edit=${encodeURIComponent(menu.menu_id)}`;
                        editLink.textContent = 'Edit';
                        actions.append(editLink);

                        const deleteForm = document.createElement('form');
                        deleteForm.method = 'post';
                        deleteForm.action = 'index.php?page=menus';
                        deleteForm.dataset.confirm = 'Delete this menu?';
                        Object.entries({
                            csrf_token: payload.csrf_token,
                            action: 'delete',
                            entity: 'menu',
                            id: menu.menu_id
                        }).forEach(([name, value]) => {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = name;
                            input.value = value;
                            deleteForm.append(input);
                        });
                        const deleteButton = document.createElement('button');
                        deleteButton.type = 'submit';
                        deleteButton.className = 'link-button danger';
                        deleteButton.textContent = 'Delete';
                        deleteForm.append(deleteButton);
                        deleteForm.addEventListener('submit', (event) => {
                            if (!window.confirm(deleteForm.dataset.confirm)) event.preventDefault();
                        });
                        actions.append(deleteForm);
                    }
                    card.append(icon, title, description, price, actions);
                    results.append(card);
                });
                if (empty) empty.hidden = payload.menus.length !== 0;
            } catch (error) {
                if (empty) {
                    empty.textContent = error.message;
                    empty.hidden = false;
                }
            }
        }, 180);
    });
});
