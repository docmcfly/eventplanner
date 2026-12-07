/**
 *
 * This file is part of the "Event Planner" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) 2025-2026 C. Gogolin <service@cylancer.net>
 *
 */

/**
 * Registers and deregisters without reloading the page: the form is sent to the
 * AJAX address (data-uri) and the event block is replaced by the answer.
 * Without JavaScript the form is sent normally and the page reloads.
 * If the request fails (e.g. the login has expired) the page is reloaded.
 */
(function () {
	'use strict';

	document.addEventListener('submit', async function (event) {
		const form = event.target.closest('.tx-eventplanner form[data-uri]');
		if (form === null) {
			return;
		}
		event.preventDefault();

		const plugin = form.closest('.tx-eventplanner');
		if (plugin.dataset.busy) {
			return;
		}
		plugin.dataset.busy = '1';

		// locked while the request is running, the clicked button shows an hourglass
		plugin.querySelectorAll('button').forEach((button) => button.disabled = true);
		form.querySelector('button')?.prepend('⌛ ');

		try {
			const response = await fetch(form.dataset.uri, {
				method: 'POST',
				headers: { 'X-Requested-With': 'XMLHttpRequest' },
			});
			if (!response.ok) {
				throw new Error('HTTP ' + response.status);
			}
			const result = await response.json();
			plugin.querySelector('.js-eventplanner-content').innerHTML = result.rendering;
			delete plugin.dataset.busy;
		} catch (error) {
			console.log(error);
			window.location.reload();
		}
	});
})();
