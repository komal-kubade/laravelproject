import './bootstrap';

// Reply form AJAX handling (delegated)
document.addEventListener('click', function (e) {
	if (e.target.matches('.js-reply-toggle')) {
		e.preventDefault();
		const id = e.target.dataset.id;
		const form = document.getElementById('reply-form-' + id);
		if (form) {
			form.classList.toggle('hidden');
			// Focus textarea when opening
			if (!form.classList.contains('hidden')) {
				const textarea = form.querySelector('textarea');
				if (textarea) textarea.focus();
			}
		}
	}
	if (e.target.matches('.js-reply-cancel')) {
		const form = e.target.closest('.js-reply-form');
		if (form) form.classList.add('hidden');
	}
});

document.addEventListener('submit', async function (e) {
	if (e.target.matches('.js-reply-form')) {
		e.preventDefault();
		const form = e.target;
		const data = new FormData(form);
		const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

		try {
			const res = await fetch(form.action, {
				method: 'POST',
				headers: {
					'X-CSRF-TOKEN': token,
					'X-Requested-With': 'XMLHttpRequest'
				},
				body: data,
			});

			const json = await res.json();
			if (json.success) {
				const parentId = data.get('parent_id');
				if (parentId) {
					const container = document.getElementById('replies-' + parentId);
					if (container) {
						container.insertAdjacentHTML('beforeend', json.html);
						// Animate the new post
						const newPost = container.lastElementChild;
						if (newPost) {
							newPost.style.opacity = '0';
							newPost.style.transform = 'translateY(-10px)';
							setTimeout(() => {
								newPost.style.transition = 'all 0.3s ease';
								newPost.style.opacity = '1';
								newPost.style.transform = 'translateY(0)';
							}, 10);
						}
					}
					form.reset();
					form.classList.add('hidden');
				} else {
					// top-level post, append to list before pagination container
					const main = document.querySelector('main');
					if (main) main.insertAdjacentHTML('afterbegin', json.html);
					form.reset();
				}
			} else {
				alert('Error creating post');
			}
		} catch (err) {
			console.error(err);
			alert('An error occurred');
		}
	}
});

// Debounced search input: submit the form after user stops typing
function debounce(fn, wait) {
	let t;
	return function (...args) {
		clearTimeout(t);
		t = setTimeout(() => fn.apply(this, args), wait);
	};
}

const searchInput = document.getElementById('search-input');
if (searchInput) {
	const handler = debounce(function () {
		const form = searchInput.closest('form');
		if (form) form.submit();
	}, 300);
	searchInput.addEventListener('input', handler);
}

// Create Topic modal handling
const createModal = document.getElementById('create-topic-modal');
const createClose = document.getElementById('create-topic-close');
const createCancel = document.getElementById('create-topic-cancel');
if (createModal) {
	const open = () => createModal.classList.remove('hidden');
	const close = () => createModal.classList.add('hidden');
	// attach to any trigger buttons (by id or class)
	const triggers = [];
	const byId = document.getElementById('create-topic-btn');
	if (byId) triggers.push(byId);
	document.querySelectorAll('.js-create-topic').forEach(el => triggers.push(el));
	triggers.forEach(t => t.addEventListener('click', open));
	if (createClose) createClose.addEventListener('click', close);
	if (createCancel) createCancel.addEventListener('click', close);
	// close on outside click
	createModal.addEventListener('click', function (e) {
		if (e.target === createModal) close();
	});
}

// Accessibility: close on ESC and manage focus
document.addEventListener('keydown', function (e) {
	if (e.key === 'Escape') {
		const modal = document.getElementById('create-topic-modal');
		if (modal && !modal.classList.contains('hidden')) {
			modal.classList.add('hidden');
		}
	}
});

// When modal opens, focus first input
const observer = new MutationObserver(function () {
	const modal = document.getElementById('create-topic-modal');
	if (!modal) return;
	if (!modal.classList.contains('hidden')) {
		const first = modal.querySelector('input[name="title"]');
		if (first) first.focus();
	}
});
const modalEl = document.getElementById('create-topic-modal');
if (modalEl) observer.observe(modalEl, { attributes: true, attributeFilter: ['class'] });

// AJAX submit for Create Topic
document.addEventListener('submit', async function (e) {
	if (e.target && e.target.id === 'create-topic-form') {
		e.preventDefault();
		const form = e.target;
		const data = new FormData(form);
		const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
		const submitBtn = form.querySelector('button[type="submit"]');
		if (submitBtn) submitBtn.disabled = true;

		// remove previous errors
		const errBox = form.querySelector('.js-errors');
		if (errBox) errBox.remove();

		try {
			const res = await fetch(form.action, {
				method: 'POST',
				headers: {
					'X-CSRF-TOKEN': token,
					'X-Requested-With': 'XMLHttpRequest'
				},
				body: data,
			});

			const json = await res.json();
			if (json.success) {
				window.location = json.url || ('/topics/' + json.id);
				return;
			}

			// validation errors (Laravel returns 422)
			if (res.status === 422) {
				const errors = await res.json();
				const list = document.createElement('div');
				list.className = 'js-errors mt-2 text-sm text-red-600';
				const msgs = [];
				for (const k in errors.errors) {
					msgs.push(errors.errors[k].join(' '));
				}
				list.innerHTML = msgs.join('<br>');
				form.querySelector('div').insertAdjacentElement('afterend', list);
			} else {
				alert('Unexpected error creating topic');
			}
		} catch (err) {
			console.error(err);
			alert('Network error');
		} finally {
			if (submitBtn) submitBtn.disabled = false;
		}
	}
});
