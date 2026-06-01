/**
 * Front-end JavaScript
 */

import * as THREE from 'three';
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader.js';
import { RoundedBoxGeometry } from 'three/examples/jsm/geometries/RoundedBoxGeometry.js';

function initTypingHero() {
	const target = document.querySelector('[data-nimini-typing]');

	if (!target) {
		return;
	}

	let words = [];

	try {
		words = JSON.parse(target.dataset.words || '[]');
	} catch (error) {
		words = [];
	}

	words = words.filter(Boolean);

	if (!words.length) {
		return;
	}

	let wordIndex = 0;
	let charIndex = 0;
	let deleting = false;

	const tick = () => {
		const word = words[wordIndex];
		target.textContent = word.slice(0, charIndex).replace(/ /g, '\n');

		if (!deleting && charIndex < word.length) {
			charIndex += 1;
			window.setTimeout(tick, 76);
			return;
		}

		if (!deleting && charIndex === word.length) {
			deleting = true;
			window.setTimeout(tick, 1400);
			return;
		}

		if (deleting && charIndex > 0) {
			charIndex -= 1;
			window.setTimeout(tick, 38);
			return;
		}

		deleting = false;
		wordIndex = (wordIndex + 1) % words.length;
		window.setTimeout(tick, 240);
	};

	charIndex = words[0].length;
	target.textContent = words[0];
	window.setTimeout(tick, 1400);
}

function createLaptopScreenTexture() {
	const canvas = document.createElement('canvas');
	canvas.width = 1280;
	canvas.height = 720;

	const context = canvas.getContext('2d');

	if (!context) {
		return null;
	}

	context.fillStyle = '#ffffff';
	context.fillRect(0, 0, canvas.width, canvas.height);
	context.fillStyle = '#630A97';
	context.font = '900 92px Arial, sans-serif';
	context.fillText('NIMINI', 74, 126);
	context.fillStyle = '#A36DBE';
	context.fillRect(74, 210, 1130, 290);
	context.fillStyle = '#ffffff';
	context.font = '800 62px Arial, sans-serif';
	context.fillText('Tehtud tööd', 780, 318);
	context.fillStyle = '#630A97';
	context.fillRect(130, 260, 315, 190);
	context.fillStyle = '#ffffff';
	context.fillRect(490, 260, 530, 190);
	context.fillStyle = '#630A97';
	context.fillRect(552, 318, 310, 24);
	context.fillRect(552, 374, 220, 20);
	context.fillRect(552, 424, 390, 18);

	const texture = new THREE.CanvasTexture(canvas);
	texture.colorSpace = THREE.SRGBColorSpace;

	return texture;
}

function createRoundedBox(width, height, depth, radius, segments, material) {
	const geometry = new RoundedBoxGeometry(width, height, depth, segments, radius);
	return new THREE.Mesh(geometry, material);
}

function createHeroLaptop(screenTexture) {
	const laptop = new THREE.Group();

	const shellMaterial = new THREE.MeshStandardMaterial({
		color: 0xb7b7b2,
		metalness: 0.74,
		roughness: 0.34,
	});
	const edgeMaterial = new THREE.MeshStandardMaterial({
		color: 0x5f5f5c,
		metalness: 0.58,
		roughness: 0.38,
	});
	const darkMaterial = new THREE.MeshStandardMaterial({
		color: 0x111216,
		metalness: 0.18,
		roughness: 0.6,
	});
	const keyMaterial = new THREE.MeshStandardMaterial({
		color: 0x0d0e12,
		metalness: 0.12,
		roughness: 0.52,
	});
	const trackpadMaterial = new THREE.MeshStandardMaterial({
		color: 0x92928e,
		metalness: 0.5,
		roughness: 0.44,
	});
	const screenMaterial = new THREE.MeshBasicMaterial({
		color: 0xffffff,
		map: screenTexture,
		toneMapped: false,
	});
	const shadowMaterial = new THREE.MeshBasicMaterial({
		color: 0x381b46,
		opacity: 0.17,
		transparent: true,
		depthWrite: false,
	});

	const shadow = new THREE.Mesh(new THREE.CircleGeometry(2.9, 72), shadowMaterial);
	shadow.scale.set(1.66, 0.43, 1);
	shadow.rotation.x = -Math.PI / 2;
	shadow.position.set(0.34, -0.67, 0.96);
	laptop.add(shadow);

	const base = createRoundedBox(5.9, 0.18, 3.52, 0.12, 8, shellMaterial);
	base.position.set(0, -0.48, 0.74);
	base.castShadow = true;
	base.receiveShadow = true;
	laptop.add(base);

	const baseLip = createRoundedBox(5.6, 0.052, 0.16, 0.035, 5, edgeMaterial);
	baseLip.position.set(0, -0.36, 2.47);
	baseLip.castShadow = true;
	laptop.add(baseLip);

	const frontCutout = createRoundedBox(0.72, 0.022, 0.05, 0.02, 5, darkMaterial);
	frontCutout.position.set(0, -0.327, 2.56);
	laptop.add(frontCutout);

	const hinge = new THREE.Mesh(new THREE.CylinderGeometry(0.075, 0.075, 5.08, 36), edgeMaterial);
	hinge.rotation.z = Math.PI / 2;
	hinge.position.set(0, -0.35, -1.03);
	hinge.castShadow = true;
	laptop.add(hinge);

	const keyboardDeck = new THREE.Mesh(new THREE.PlaneGeometry(3.92, 1.28), darkMaterial);
	keyboardDeck.rotation.x = -Math.PI / 2;
	keyboardDeck.position.set(0, -0.377, 0.1);
	laptop.add(keyboardDeck);

	const keyGeometry = new RoundedBoxGeometry(0.21, 0.018, 0.13, 3, 0.025);
	const keyRows = [13, 13, 12, 11, 9];

	keyRows.forEach((keyCount, rowIndex) => {
		const rowWidth = keyCount * 0.24;
		const z = -0.34 + rowIndex * 0.22;

		for (let keyIndex = 0; keyIndex < keyCount; keyIndex += 1) {
			const key = new THREE.Mesh(keyGeometry, keyMaterial);
			key.position.set(-rowWidth / 2 + keyIndex * 0.24 + 0.12, -0.325, z);
			key.castShadow = true;
			laptop.add(key);
		}
	});

	const trackpad = createRoundedBox(1.62, 0.018, 0.98, 0.045, 6, trackpadMaterial);
	trackpad.position.set(0, -0.322, 1.48);
	trackpad.castShadow = true;
	laptop.add(trackpad);

	const grilleGeometry = new THREE.CircleGeometry(0.018, 12);
	const grilleMaterial = new THREE.MeshBasicMaterial({ color: 0x26272a });

	[-1, 1].forEach((side) => {
		for (let column = 0; column < 4; column += 1) {
			for (let row = 0; row < 6; row += 1) {
				const grilleDot = new THREE.Mesh(grilleGeometry, grilleMaterial);
				grilleDot.rotation.x = -Math.PI / 2;
				grilleDot.position.set(side * (2.08 + column * 0.12), -0.314, -0.46 + row * 0.14);
				laptop.add(grilleDot);
			}
		}
	});

	const lid = new THREE.Group();
	lid.position.set(0, -0.39, -1.04);
	lid.rotation.x = -0.39;

	const lidShell = createRoundedBox(5.72, 3.58, 0.13, 0.11, 8, shellMaterial);
	lidShell.position.set(0, 1.72, 0);
	lidShell.castShadow = true;
	lidShell.receiveShadow = true;
	lid.add(lidShell);

	const bezel = new THREE.Mesh(new THREE.PlaneGeometry(5.3, 3.18), darkMaterial);
	bezel.position.set(0, 1.72, 0.075);
	lid.add(bezel);

	const screen = new THREE.Mesh(new THREE.PlaneGeometry(4.88, 2.98), screenMaterial);
	screen.position.set(0, 1.65, 0.084);
	lid.add(screen);

	const notch = createRoundedBox(0.48, 0.14, 0.018, 0.055, 6, darkMaterial);
	notch.position.set(0, 3.16, 0.092);
	lid.add(notch);

	laptop.add(lid);

	laptop.rotation.set(-0.02, -0.07, 0.01);
	laptop.position.set(-0.44, 0.02, 0);
	laptop.scale.setScalar(0.72);

	return {
		group: laptop,
		screenMaterial,
		applyScreenTexture(texture) {
			screenMaterial.map = texture;
			screenMaterial.needsUpdate = true;
		},
	};
}

function isLikelyScreenMaterial(material) {
	if (!material) {
		return false;
	}

	const materialName = (material.name || '').toLowerCase();

	return (
		Boolean(material.emissiveMap) ||
		materialName.includes('nimini-screen') ||
		materialName.includes('screen') ||
		materialName.includes('display')
	);
}

function applyScreenTextureToModel(root, texture) {
	const screenMaterial = new THREE.MeshBasicMaterial({
		name: 'nimini-screen-material',
		color: 0xffffff,
		map: texture,
		side: THREE.DoubleSide,
		toneMapped: false,
	});
	let applied = false;

	root.traverse((node) => {
		if (!node.isMesh || !node.material) {
			return;
		}

		if (Array.isArray(node.material)) {
			node.material = node.material.map((material) => {
				if (isLikelyScreenMaterial(material)) {
					applied = true;
					return screenMaterial;
				}

				return material;
			});
			return;
		}

		if (isLikelyScreenMaterial(node.material)) {
			node.material = screenMaterial;
			applied = true;
		}
	});

	return applied;
}

function normalizeImportedLaptop(root, texture) {
	const group = new THREE.Group();

	root.updateMatrixWorld(true);
	const box = new THREE.Box3().setFromObject(root);
	const size = box.getSize(new THREE.Vector3());
	const center = box.getCenter(new THREE.Vector3());
	const maxAxis = Math.max(size.x, size.y, size.z);

	root.position.sub(center);
	root.scale.setScalar(maxAxis > 0 ? 5.4 / maxAxis : 1);

	root.traverse((node) => {
		if (!node.isMesh) {
			return;
		}

		node.visible = true;
		node.castShadow = true;
		node.receiveShadow = true;
		node.frustumCulled = false;

		const materials = Array.isArray(node.material) ? node.material : [node.material];

		materials.forEach((material) => {
			if (!material) {
				return;
			}

			material.transparent = false;
			material.opacity = 1;
			material.side = THREE.DoubleSide;

			if (isLikelyScreenMaterial(material)) {
				material.needsUpdate = true;
				return;
			}

			material.envMapIntensity = 0.85;

			if (material.metalness !== undefined) {
				material.metalness = Math.max(material.metalness, 0.46);
			}

			if (material.roughness !== undefined) {
				material.roughness = Math.min(Math.max(material.roughness, 0.28), 0.58);
			}

			material.needsUpdate = true;
		});
	});

	applyScreenTextureToModel(root, texture);

	group.add(root);
	group.rotation.set(-0.04, 0.27, 0.01);
	group.position.set(0.58, 0.12, 0);
	group.scale.setScalar(0.81);
	group.updateMatrixWorld(true);

	const finalBox = new THREE.Box3().setFromObject(group);
	const finalCenter = finalBox.getCenter(new THREE.Vector3());
	group.position.sub(finalCenter);
	group.position.x -= 1.05;
	group.position.y += 0.38;

	return {
		group,
		applyScreenTexture(textureToApply) {
			applyScreenTextureToModel(root, textureToApply);
		},
		initialTexture: texture,
	};
}

function loadImportedLaptop(modelUrl, texture) {
	const loader = new GLTFLoader();

	return new Promise((resolve, reject) => {
		loader.load(
			modelUrl,
			(gltf) => resolve(normalizeImportedLaptop(gltf.scene, texture)),
			undefined,
			reject
		);
	});
}

function initHomeLaptop() {
	const container = document.getElementById('nimini-home-laptop');

	if (!container) {
		return;
	}

	const screenUrl = container.dataset.screenUrl;
	const modelUrl = container.dataset.modelUrl;
	const scene = new THREE.Scene();
	const camera = new THREE.PerspectiveCamera(32, 1, 0.1, 100);
	camera.position.set(4.65, 2.62, 10.4);
	camera.lookAt(-0.18, 0.28, 0.42);

	const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
	renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
	renderer.setClearColor(0x000000, 0);
	renderer.outputColorSpace = THREE.SRGBColorSpace;
	renderer.shadowMap.enabled = true;
	renderer.shadowMap.type = THREE.PCFSoftShadowMap;
	container.appendChild(renderer.domElement);

	const ambientLight = new THREE.HemisphereLight(0xffffff, 0x6f398b, 2.8);
	scene.add(ambientLight);

	const keyLight = new THREE.DirectionalLight(0xffffff, 5.2);
	keyLight.position.set(4.5, 6.5, 5.4);
	keyLight.castShadow = true;
	scene.add(keyLight);

	const fillLight = new THREE.DirectionalLight(0xd9c1ff, 2.2);
	fillLight.position.set(-3.8, 2.6, 2.8);
	scene.add(fillLight);

	let activeTexture = createLaptopScreenTexture();
	let model = createHeroLaptop(activeTexture);
	let baseX = model.group.position.x;
	let baseY = model.group.position.y;
	let baseRotationX = model.group.rotation.x;
	let baseRotationY = model.group.rotation.y;
	let modelMounted = false;

	const mountModel = (nextModel) => {
		if (modelMounted) {
			scene.remove(model.group);
		}
		model = nextModel;
		baseX = model.group.position.x;
		baseY = model.group.position.y;
		baseRotationX = model.group.rotation.x;
		baseRotationY = model.group.rotation.y;
		scene.add(model.group);
		modelMounted = true;

		container.classList.add('is-model-loaded');
	};

	if (screenUrl) {
		const textureLoader = new THREE.TextureLoader();

		textureLoader.load(
			screenUrl,
			(texture) => {
				texture.colorSpace = THREE.SRGBColorSpace;
				texture.anisotropy = renderer.capabilities.getMaxAnisotropy();
				activeTexture = texture;

				if (model.applyScreenTexture) {
					model.applyScreenTexture(activeTexture);
				}
			}
		);
	}

	let frame = 0;

	if (modelUrl) {
		loadImportedLaptop(modelUrl, activeTexture)
			.then((importedModel) => {
				mountModel(importedModel);
				if (model.applyScreenTexture) {
					model.applyScreenTexture(activeTexture);
				}
				const bounds = new THREE.Box3().setFromObject(importedModel.group);
				const size = bounds.getSize(new THREE.Vector3());
				const center = bounds.getCenter(new THREE.Vector3());

				container.dataset.modelSize = size.toArray().map((value) => value.toFixed(3)).join(',');
				container.dataset.modelCenter = center.toArray().map((value) => value.toFixed(3)).join(',');
			})
			.catch((error) => {
				console.error('Nimini hero 3D model failed to load:', error);
				mountModel(model);
			});
	} else {
		mountModel(model);
	}

	const resize = () => {
		const width = container.clientWidth || 640;
		const height = container.clientHeight || 420;
		renderer.setSize(width, height, false);
		camera.aspect = width / height;
		camera.updateProjectionMatrix();
	};

	resize();
	window.addEventListener('resize', resize);

	const mobileHeroQuery = window.matchMedia('(max-width: 767px)');

	const animate = () => {
		frame = window.requestAnimationFrame(animate);

		const time = performance.now() * 0.001;
		const mobileOffsetX = mobileHeroQuery.matches ? 0.62 : 0;
		const idleRotationY = Math.sin(time * 0.34) * 0.18;
		const idleRotationX = Math.sin(time * 0.28) * 0.022;

		model.group.position.x = baseX + mobileOffsetX;
		model.group.rotation.x = baseRotationX + idleRotationX;
		model.group.rotation.y = baseRotationY + idleRotationY;
		model.group.position.y = baseY + Math.sin(time * 0.9) * 0.038;

		renderer.render(scene, camera);
	};

	animate();

	document.addEventListener('visibilitychange', () => {
		if (document.hidden && frame) {
			window.cancelAnimationFrame(frame);
			frame = 0;
		} else if (!frame) {
			animate();
		}
	});
}

function initCarousels() {
	document.querySelectorAll('[data-nimini-carousel]').forEach((carousel) => {
		const track = carousel.querySelector('.nimini-carousel-track');
		const previous = carousel.querySelector('.nimini-carousel-prev');
		const next = carousel.querySelector('.nimini-carousel-next');

		if (!track) {
			return;
		}

		const scroll = (direction) => {
			const firstSlide = track.children[0];
			const slideWidth = firstSlide ? firstSlide.getBoundingClientRect().width : track.clientWidth;
			const amount = Math.min(track.clientWidth * 0.9, slideWidth + 32);

			track.scrollBy({
				left: amount * direction,
				behavior: 'smooth',
			});
		};

		if (previous) {
			previous.addEventListener('click', () => scroll(-1));
		}

		if (next) {
			next.addEventListener('click', () => scroll(1));
		}

		let isDragging = false;
		let startX = 0;
		let startScrollLeft = 0;
		let hasDragged = false;

		track.addEventListener('mousedown', (e) => {
			isDragging = true;
			hasDragged = false;
			startX = e.pageX - track.offsetLeft;
			startScrollLeft = track.scrollLeft;
			track.classList.add('is-dragging');
		});

		window.addEventListener('mousemove', (e) => {
			if (!isDragging) return;
			const x = e.pageX - track.offsetLeft;
			const walk = x - startX;
			if (Math.abs(walk) > 4) hasDragged = true;
			track.scrollLeft = startScrollLeft - walk;
		});

		window.addEventListener('mouseup', () => {
			if (!isDragging) return;
			isDragging = false;
			track.classList.remove('is-dragging');
		});

		track.addEventListener('click', (e) => {
			if (hasDragged) e.preventDefault();
		}, true);

		const autoplayDelay = parseInt(carousel.getAttribute('data-nimini-autoplay'), 10);
		if (autoplayDelay && autoplayDelay > 0) {
			let timer = null;
			let paused = false;

			const atEnd = () => {
				return track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
			};

			const tick = () => {
				if (paused) return;
				if (atEnd()) {
					track.scrollTo({ left: 0, behavior: 'smooth' });
				} else {
					scroll(1);
				}
			};

			const start = () => {
				stop();
				timer = window.setInterval(tick, autoplayDelay);
			};

			const stop = () => {
				if (timer) {
					window.clearInterval(timer);
					timer = null;
				}
			};

			carousel.addEventListener('mouseenter', () => { paused = true; });
			carousel.addEventListener('mouseleave', () => { paused = false; });
			carousel.addEventListener('focusin', () => { paused = true; });
			carousel.addEventListener('focusout', () => { paused = false; });
			document.addEventListener('visibilitychange', () => {
				if (document.hidden) stop(); else start();
			});

			start();
		}
	});
}

function initMobileMenuAccordion() {
	const menu = document.getElementById('nimini-mobile-menu-items');

	if (!menu || menu.dataset.niminiAccordionInitialized === 'true') {
		return;
	}

	menu.dataset.niminiAccordionInitialized = 'true';

	const getExpandableMenuItem = (link) => {
		const menuItem = link.closest('li');

		if (!menuItem) {
			return null;
		}

		const hasChildren = menuItem.classList.contains('menu-item-has-children') || menuItem.classList.contains('page_item_has_children');
		const submenu = Array.from(menuItem.children).find((child) => child.classList.contains('sub-menu'));

		if (!hasChildren || !submenu) {
			return null;
		}

		return menuItem;
	};

	const parentLinks = menu.querySelectorAll('.menu-item-has-children > a, .page_item_has_children > a');

	parentLinks.forEach((link) => {
		const menuItem = getExpandableMenuItem(link);

		if (!menuItem) {
			return;
		}

		if (
			menuItem.classList.contains('current-menu-item') ||
			menuItem.classList.contains('current-menu-ancestor') ||
			menuItem.classList.contains('current_page_item') ||
			menuItem.classList.contains('current_page_ancestor')
		) {
			menuItem.classList.add('is-submenu-open');
		}

		link.setAttribute('aria-expanded', menuItem.classList.contains('is-submenu-open') ? 'true' : 'false');
		link.setAttribute('aria-haspopup', 'true');
	});

	menu.addEventListener('click', (event) => {
		const link = event.target instanceof Element ? event.target.closest('a') : null;

		if (!link || !menu.contains(link)) {
			return;
		}

		const menuItem = getExpandableMenuItem(link);

		if (!menuItem) {
			return;
		}

		event.preventDefault();
		event.stopPropagation();

		const isOpen = menuItem.classList.toggle('is-submenu-open');
		link.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
	});
}

function initMobileMenuOverlay() {
	const closeButtons = document.querySelectorAll('[data-mobile-menu-close]');

	closeButtons.forEach((button) => {
		button.addEventListener('click', () => {
			const menu = button.closest('.nimini-mobile-menu');

			if (menu) {
				menu.open = false;
			}
		});
	});

	document.querySelectorAll('.nimini-mobile-menu-contact').forEach((link) => {
		link.addEventListener('click', () => {
			const menu = link.closest('.nimini-mobile-menu');

			if (menu) {
				menu.open = false;
			}
		});
	});
}

function initProjectModals() {
	const dialog = document.querySelector('[data-nimini-project-modal]');

	if (typeof HTMLDialogElement === 'undefined' || !(dialog instanceof HTMLDialogElement) || typeof dialog.showModal !== 'function') {
		return;
	}

	const content = dialog.querySelector('[data-nimini-project-modal-content]');
	const closeButton = dialog.querySelector('[data-nimini-project-modal-close]');
	let lastActiveElement = null;
	let activeProjectSlug = '';
	let shouldUpdateUrlOnClose = true;

	if (!content) {
		return;
	}

	const projectParam = 'project';

	const getProjectSlugFromUrl = () => {
		try {
			return new URL(window.location.href).searchParams.get(projectParam) || '';
		} catch (error) {
			return '';
		}
	};

	const setProjectSlugInUrl = (slug, replace = false) => {
		if (!window.history || typeof window.history.pushState !== 'function') {
			return;
		}

		try {
			const url = new URL(window.location.href);

			if (slug) {
				url.searchParams.set(projectParam, slug);
			} else {
				url.searchParams.delete(projectParam);
			}

			const nextUrl = `${url.pathname}${url.search}${url.hash}`;
			const currentUrl = `${window.location.pathname}${window.location.search}${window.location.hash}`;

			if (nextUrl === currentUrl) {
				return;
			}

			const historyMethod = replace ? 'replaceState' : 'pushState';
			window.history[historyMethod]({ niminiProject: slug || null }, '', nextUrl);
		} catch (error) {
			// Keep the modal usable if URL parsing is blocked for any reason.
		}
	};

	const getTriggerBySlug = (slug) => {
		if (!slug) {
			return null;
		}

		return Array.from(document.querySelectorAll('[data-nimini-project-modal-trigger]')).find((trigger) => {
			return trigger.getAttribute('data-project-slug') === slug;
		});
	};

	const closeDialog = (updateUrl = true) => {
		shouldUpdateUrlOnClose = updateUrl;

		if (dialog.open) {
			dialog.close();
		}
	};

	const clearDialog = () => {
		if (shouldUpdateUrlOnClose && activeProjectSlug && getProjectSlugFromUrl() === activeProjectSlug) {
			setProjectSlugInUrl('', true);
		}

		content.replaceChildren();
		document.documentElement.classList.remove('nimini-project-modal-open');

		if (lastActiveElement && typeof lastActiveElement.focus === 'function') {
			lastActiveElement.focus({ preventScroll: true });
		}

		lastActiveElement = null;
		activeProjectSlug = '';
		shouldUpdateUrlOnClose = true;
	};

	const openProjectModal = (trigger, updateUrl = true) => {
		const templateId = trigger.getAttribute('data-modal-template');
		const template = templateId ? document.getElementById(templateId) : null;

		if (!(template instanceof HTMLTemplateElement)) {
			return false;
		}

		lastActiveElement = trigger;
		activeProjectSlug = trigger.getAttribute('data-project-slug') || '';
		content.replaceChildren(template.content.cloneNode(true));

		const title = content.querySelector('[id^="nimini-project-modal-title-"]');

		if (title) {
			dialog.setAttribute('aria-labelledby', title.id);
		} else {
			dialog.removeAttribute('aria-labelledby');
		}

		if (updateUrl && activeProjectSlug) {
			setProjectSlugInUrl(activeProjectSlug);
		}

		document.documentElement.classList.add('nimini-project-modal-open');

		if (!dialog.open) {
			dialog.showModal();
		}

		if (closeButton) {
			closeButton.focus({ preventScroll: true });
		}

		return true;
	};

	document.addEventListener('click', (event) => {
		if (event.defaultPrevented || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
			return;
		}

		const trigger = event.target instanceof Element ? event.target.closest('[data-nimini-project-modal-trigger]') : null;

		if (!trigger) {
			return;
		}

		if (openProjectModal(trigger)) {
			event.preventDefault();
		}
	});

	dialog.addEventListener('click', (event) => {
		if (event.target === dialog) {
			closeDialog();
			return;
		}

		const closeTrigger = event.target instanceof Element ? event.target.closest('[data-nimini-project-modal-close]') : null;

		if (closeTrigger) {
			event.preventDefault();
			closeDialog();
		}
	});

	dialog.addEventListener('close', clearDialog);

	window.addEventListener('popstate', () => {
		const projectSlug = getProjectSlugFromUrl();
		const trigger = getTriggerBySlug(projectSlug);

		if (trigger) {
			openProjectModal(trigger, false);
			return;
		}

		if (dialog.open) {
			closeDialog(false);
		}
	});

	const initialProjectSlug = getProjectSlugFromUrl();
	const initialTrigger = getTriggerBySlug(initialProjectSlug);

	if (initialTrigger) {
		window.requestAnimationFrame(() => {
			openProjectModal(initialTrigger, false);
		});
	}
}

document.addEventListener('DOMContentLoaded', () => {
	[
		initMobileMenuAccordion,
		initMobileMenuOverlay,
		initProjectModals,
		initTypingHero,
		initHomeLaptop,
		initCarousels,
	].forEach((initializer) => {
		try {
			initializer();
		} catch (error) {
			console.error('Nimini initializer failed:', error);
		}
	});
});
