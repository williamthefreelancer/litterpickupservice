(() => {
	const root = document.querySelector(".lps-quote");
	if (!root) return;

	const reveal = () => {
		root.classList.add("is-ready");
		root.setAttribute("data-lps-ready", "true");
	};

	if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
		reveal();
		return;
	}

	if (document.readyState === "complete") {
		requestAnimationFrame(reveal);
	} else {
		window.addEventListener("load", () => requestAnimationFrame(reveal), { once: true });
	}
})();
