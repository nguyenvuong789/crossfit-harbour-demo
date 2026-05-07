(function () {
	"use strict";

	var header = document.querySelector("[data-cfh-header]");
	var mobileCta = document.querySelector("[data-cfh-mobile-cta]");
	var hero = document.querySelector(".cfh-hero");
	var moreToggle = document.querySelector("[data-cfh-more-toggle]");
	var morePanel = document.querySelector("[data-cfh-more]");
	var accordions = Array.prototype.slice.call(document.querySelectorAll(".cfh-day-accordion"));
	var langButtons = Array.prototype.slice.call(document.querySelectorAll("[data-cfh-lang]"));
	var translations = window.CFH_TRANSLATIONS || null;

	function onScroll() {
		var scrolled = window.scrollY > 18;

		if (header) {
			header.classList.toggle("is-scrolled", scrolled);
		}

		if (mobileCta && hero) {
			mobileCta.classList.toggle("is-visible", window.scrollY > hero.offsetHeight * 0.55);
		}
	}

	if (moreToggle && morePanel) {
		moreToggle.addEventListener("click", function () {
			var isHidden = morePanel.hasAttribute("hidden");
			if (isHidden) {
				morePanel.removeAttribute("hidden");
				moreToggle.textContent = moreToggle.getAttribute("data-less") || "Show less";
			} else {
				morePanel.setAttribute("hidden", "");
				moreToggle.textContent = moreToggle.getAttribute("data-more") || "Read more";
			}
		});
	}

	if (accordions.length) {
		var today = new Date().getDay();
		var normalizedToday = today === 0 ? "1" : String(today);
		var scheduleDays = Array.prototype.slice.call(document.querySelectorAll(".cfh-schedule-day"));
		var todayPanel = accordions.find(function (accordion) {
			return accordion.getAttribute("data-day") === normalizedToday;
		});
		var todayColumn = scheduleDays.find(function (day) {
			return day.getAttribute("data-day") === normalizedToday;
		});

		if (todayPanel) {
			todayPanel.setAttribute("open", "");
			todayPanel.classList.add("is-today");
		}

		if (todayColumn) {
			todayColumn.classList.add("is-today");
		}

		accordions.forEach(function (accordion) {
			accordion.addEventListener("toggle", function () {
				if (!accordion.open || accordion.hasAttribute("data-cfh-initialized")) {
					accordion.removeAttribute("data-cfh-initialized");
					return;
				}

				window.setTimeout(function () {
					accordion.scrollIntoView({ behavior: "smooth", block: "start" });
				}, 120);
			});
		});

		if (todayPanel) {
			todayPanel.setAttribute("data-cfh-initialized", "true");
		}
	}

	function applyLanguage(lang) {
		if (!translations || !translations[lang]) {
			return;
		}

		document.documentElement.lang = lang === "vi" ? "vi" : "en";
		document.documentElement.setAttribute("data-lang", lang);

		Object.keys(translations[lang]).forEach(function (key) {
			var nodes = document.querySelectorAll("[data-i18n='" + key + "']");
			nodes.forEach(function (node) {
				node.textContent = translations[lang][key];
			});
		});

		var moreToggle = document.querySelector("[data-cfh-more-toggle]");
		var morePanel = document.querySelector("[data-cfh-more]");
		if (moreToggle) {
			moreToggle.setAttribute("data-more", translations[lang].read_more || "Read more");
			moreToggle.setAttribute("data-less", translations[lang].show_less || "Show less");
			moreToggle.textContent = morePanel && !morePanel.hasAttribute("hidden")
				? moreToggle.getAttribute("data-less")
				: moreToggle.getAttribute("data-more");
		}

		langButtons.forEach(function (button) {
			var active = button.getAttribute("data-cfh-lang") === lang;
			button.classList.toggle("is-active", active);
			button.setAttribute("aria-pressed", active ? "true" : "false");
		});

		try {
			window.localStorage.setItem("cfh-lang", lang);
		} catch (error) {
			/* Storage is optional for the static prototype. */
		}
	}

	if (langButtons.length && translations) {
		var storedLang = "en";
		try {
			storedLang = window.localStorage.getItem("cfh-lang") || "en";
		} catch (error) {
			storedLang = "en";
		}

		langButtons.forEach(function (button) {
			button.addEventListener("click", function () {
				applyLanguage(button.getAttribute("data-cfh-lang"));
			});
		});

		applyLanguage(translations[storedLang] ? storedLang : "en");
	}

	window.addEventListener("scroll", onScroll, { passive: true });
	window.addEventListener("resize", onScroll);
	onScroll();
})();
