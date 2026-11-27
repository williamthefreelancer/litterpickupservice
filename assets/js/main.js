(() => {
	const root = document.querySelector(".lps-quote");
	if (!root) return;

	const reveal = () => {
		root.classList.add("is-ready");
		root.setAttribute("data-lps-ready", "true");
	};

	if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
		reveal();
	} else if (document.readyState === "complete") {
		requestAnimationFrame(reveal);
	} else {
		window.addEventListener("load", () => requestAnimationFrame(reveal), { once: true });
	}

	const dialog = document.getElementById("lps-quote-dialog");
	if (!dialog || typeof dialog.showModal !== "function") return;

	const openers = document.querySelectorAll("[data-lps-quote-open]");
	const closers = dialog.querySelectorAll("[data-lps-quote-close]");

	const openQuote = () => {
		if (!dialog.open) dialog.showModal();
	};

	const closeQuote = () => {
		if (dialog.open) dialog.close();
	};

	openers.forEach((btn) => {
		btn.addEventListener("click", openQuote);
	});

	closers.forEach((btn) => {
		btn.addEventListener("click", closeQuote);
	});

	dialog.addEventListener("click", (event) => {
		if (event.target === dialog) closeQuote();
	});

	if (dialog.hasAttribute("data-lps-quote-open-on-load")) {
		openQuote();
	}
})();
