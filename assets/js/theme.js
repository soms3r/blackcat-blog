// ===== Hero typing effect =====
(function initHeroTyping(){
	const el = document.querySelector('[data-blackcat-typing]');
	if(!el || !window.BlackCatBlog || !BlackCatBlog.heroEnabled) return;

	const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	const target = el.querySelector('.blackcat-hackhero__typingText');
	if(!target) return;

	let words = [];
	try{
		words = JSON.parse(el.getAttribute('data-blackcat-typing') || '[]');
	}catch(e){ words = []; }

	words = (words || []).filter(Boolean);
	if(words.length === 0){
		target.textContent = '';
		return;
	}

	// If reduced motion: show first word only.
	if(prefersReduced){
		target.textContent = words[0];
		return;
	}

	const typeSpeed = Math.max(10, parseInt(BlackCatBlog.heroTypingSpeed || 70, 10));
	const eraseSpeed = Math.max(10, parseInt(BlackCatBlog.heroEraseSpeed || 35, 10));
	const pauseMs = Math.max(100, parseInt(BlackCatBlog.heroPauseMs || 1100, 10));

	let w = 0;
	let i = 0;
	let typing = true;

	function tick(){
		const word = words[w % words.length];

		if(typing){
			i++;
			target.textContent = word.slice(0, i);
			if(i >= word.length){
				typing = false;
				window.setTimeout(tick, pauseMs);
				return;
			}
			window.setTimeout(tick, typeSpeed);
		}else{
			i--;
			target.textContent = word.slice(0, i);
			if(i <= 0){
				typing = true;
				w++;
				window.setTimeout(tick, 250);
				return;
			}
			window.setTimeout(tick, eraseSpeed);
		}
	}

	tick();
})();

// ===== Time-based sky gradient =====
(function initSkyGradient(){
	if(!window.BlackCatBlog || !BlackCatBlog.skyEnabled) return;

	const root = document.documentElement;

	const palettes = [
		{ name:'night',   from: 0,  to: 4,  c1:'#020617', c2:'#0f172a', c3:'#1e1b4b' },
		{ name:'dawn',    from: 5,  to: 7,  c1:'#4c1d95', c2:'#db2777', c3:'#f59e0b' },
		{ name:'morning', from: 8,  to: 10, c1:'#bae6fd', c2:'#e0f2fe', c3:'#fef3c7' },
		{ name:'day',     from: 11, to: 16, c1:'#dbeafe', c2:'#f0f4f8', c3:'#e0e7ff' },
		{ name:'sunset',  from: 17, to: 19, c1:'#be185d', c2:'#ea580c', c3:'#fbbf24' },
		{ name:'evening', from: 20, to: 23, c1:'#1e1b4b', c2:'#312e81', c3:'#0f172a' }
	];

	function getPaletteByHour(hour){
		for(const p of palettes){
			if(hour >= p.from && hour <= p.to) return p;
		}
		return palettes[3];
	}

	function applyPalette(p){
		root.style.setProperty('--blackcat-sky-1', p.c1);
		root.style.setProperty('--blackcat-sky-2', p.c2);
		root.style.setProperty('--blackcat-sky-3', p.c3);
		root.setAttribute('data-blackcat-sky', p.name);
	}

	function update(){
		const now = new Date();
		applyPalette(getPaletteByHour(now.getHours()));
	}

	update();
	window.setInterval(update, 10 * 60 * 1000);
})();

// ===== Ghost Category Bar =====
(function initGhostBar(){
	const primaryCats = document.querySelector('[data-blackcat-cats]');
	const ghostBar = document.querySelector('[data-sticky-category-bar]');
	if(!primaryCats || !ghostBar) return;

	const toggle = ghostBar.querySelector('.ghost-bar-toggle');
	const list = ghostBar.querySelector('.ghost-bar-list');
	const icon = ghostBar.querySelector('.ghost-bar-icon');
	if(!toggle || !list || !icon) return;

	const primaryList = primaryCats.querySelector('ul');
	if(primaryList){
		list.innerHTML = primaryList.innerHTML;
	}

	toggle.addEventListener('click', function(e){
		e.stopPropagation();
		const expanded = ghostBar.classList.toggle('is-expanded');
		toggle.setAttribute('aria-expanded', expanded);
		list.setAttribute('aria-hidden', !expanded);
		icon.textContent = expanded ? '\u2212' : '+';
		if(expanded){
			ghostBar.classList.add('is-visible');
		}
	});

	const observer = new IntersectionObserver(function(entries){
		entries.forEach(function(entry){
			if(entry.boundingClientRect.top < 0){
				ghostBar.classList.add('is-visible');
			} else {
				ghostBar.classList.remove('is-visible');
				ghostBar.classList.remove('is-expanded');
				toggle.setAttribute('aria-expanded', 'false');
				list.setAttribute('aria-hidden', 'true');
				icon.textContent = '+';
			}
		});
	}, { threshold: 0 });

	observer.observe(primaryCats);
})();

// ===== Search bar toggle =====
(function initSearch(){
	const btn = document.querySelector('[data-blackcat-toggle="search"]');
	const bar  = document.querySelector('.blackcat-searchbar');
	if(!btn || !bar) return;

	btn.addEventListener('click', function(){
		bar.classList.toggle('is-open');
		if(bar.classList.contains('is-open')){
			const input = bar.querySelector('input[type="search"]');
			if(input) input.focus();
		}
	});

	document.addEventListener('keydown', function(e){
		if(e.key === 'Escape' && bar.classList.contains('is-open')){
			bar.classList.remove('is-open');
		}
	});
})();

// ===== Reading progress bar =====
(function initReadingProgress(){
	const bar = document.querySelector('.blackcat-reading-progress');
	if(!bar) return;

	function update(){
		const h = document.documentElement;
		const pct = (h.scrollTop / (h.scrollHeight - h.clientHeight)) * 100;
		bar.style.width = Math.min(pct, 100) + '%';
	}

	window.addEventListener('scroll', update, { passive: true });
	update();
})();

// ===== Auto-TOC on single posts =====
(function initTOC(){
	const tocContainer = document.querySelector('[data-blackcat-toc]');
	if(!tocContainer) return;

	const entry = document.querySelector('.entry-content');
	if(!entry) return;

	const headings = entry.querySelectorAll('h2, h3');
	if(headings.length < 2){
		tocContainer.style.display = 'none';
		return;
	}

	const list = document.createElement('ul');
	headings.forEach(function(h, idx){
		const id = h.id || 'heading-' + idx;
		h.id = id;

		const li = document.createElement('li');
		const a = document.createElement('a');
		a.href = '#' + id;
		a.textContent = h.textContent;
		li.appendChild(a);
		list.appendChild(li);
	});

	tocContainer.appendChild(list);
})();

// ===== AJAX Load More Posts =====
(function initLoadMore(){
	if(!window.BlackCatBlog) return;

	const target = document.querySelector('#blackcat-posts');
	if(!target) return;

	const btn = document.querySelector('[data-blackcat-loadmore]');
	if(!btn) return;

	let loading = false;

	btn.addEventListener('click', function(){
		if(loading) return;
		loading = true;
		btn.disabled = true;
		btn.textContent = 'Loading...';

		const paged = parseInt(btn.getAttribute('data-paged') || '1', 10);
		const cat   = btn.getAttribute('data-cat') || '';
		const data  = new FormData();
		data.append('action', 'blackcat_load_more');
		data.append('nonce', BlackCatBlog.nonce);
		data.append('paged', paged);
		if(cat) data.append('cat', cat);

		fetch(BlackCatBlog.ajaxUrl, {
			method: 'POST',
			body: data
		})
		.then(function(r){ return r.json(); })
		.then(function(res){
			loading = false;
			btn.disabled = false;
			btn.textContent = 'Load more';

			if(!res.success) return;

			target.insertAdjacentHTML('beforeend', res.data.html);

			const nextPaged = parseInt(res.data.nextPaged || paged + 1, 10);
			btn.setAttribute('data-paged', nextPaged);

			if(!res.data.hasMore){
				btn.style.display = 'none';
			}
		})
		.catch(function(){
			loading = false;
			btn.disabled = false;
			btn.textContent = 'Load more';
		});
	});
})();