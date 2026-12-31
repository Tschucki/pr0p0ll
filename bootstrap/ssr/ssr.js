import { createBlock, createCommentVNode, createSSRApp, createTextVNode, createVNode, h, mergeProps, openBlock, resolveComponent, resolveDirective, toDisplayString, unref, useSSRContext, withCtx } from "vue";
import { ssrGetDirectiveProps, ssrInterpolate, ssrRenderAttr, ssrRenderAttrs, ssrRenderComponent, ssrRenderSlot } from "vue/server-renderer";
import { Head, Link, createInertiaApp } from "@inertiajs/vue3";
import createServer from "@inertiajs/vue3/server";
import { renderToString } from "@vue/server-renderer";
import { MotionPlugin } from "@vueuse/motion";
// \0rolldown/runtime.js
var __defProp = Object.defineProperty;
var __exportAll = (all, flags) => {
	let target = Object.setPrototypeOf({}, null);
	for (var name in all) __defProp(target, name, {
		get: all[name],
		enumerable: true
	});
	if (!(flags & 1)) __defProp(target, Symbol.toStringTag, { value: "Module" });
	return flags & 2 ? target : Object.preventExtensions(target);
};
// \0plugin-vue:export-helper
var _plugin_vue_export_helper_default = (sfc, props) => {
	const target = sfc.__vccOpts || sfc;
	for (const [key, val] of props) target[key] = val;
	return target;
};
// resources/js/components/Container.vue
var _sfc_main$9 = { name: "Container" };
function _sfc_ssrRender$3(_ctx, _push, _parent, _attrs, $props, $setup, $data, $options) {
	_push(`<div${ssrRenderAttrs(mergeProps({ class: "relative mx-auto max-w-7xl px-6 lg:px-8" }, _attrs))}><div class="mx-auto max-w-2xl lg:max-w-none">`);
	ssrRenderSlot(_ctx.$slots, "default", {}, null, _push, _parent);
	_push(`</div></div>`);
}
var _sfc_setup$9 = _sfc_main$9.setup;
_sfc_main$9.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/Container.vue");
	return _sfc_setup$9 ? _sfc_setup$9(props, ctx) : void 0;
};
var Container_default = /*#__PURE__*/ _plugin_vue_export_helper_default(_sfc_main$9, [["ssrRender", _sfc_ssrRender$3]]);
// resources/js/components/Pr0Button.vue
var _sfc_main$8 = { name: "Pr0Button" };
function _sfc_ssrRender$2(_ctx, _push, _parent, _attrs, $props, $setup, $data, $options) {
	_push(`<button${ssrRenderAttrs(mergeProps({ class: "inline-flex cursor-pointer rounded-lg bg-pr0gramm-500 px-4 py-1.5 text-sm font-semibold text-white transition hover:bg-pr0gramm-500/80" }, _attrs))}>`);
	ssrRenderSlot(_ctx.$slots, "default", {}, null, _push, _parent);
	_push(`</button>`);
}
var _sfc_setup$8 = _sfc_main$8.setup;
_sfc_main$8.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/Pr0Button.vue");
	return _sfc_setup$8 ? _sfc_setup$8(props, ctx) : void 0;
};
var Pr0Button_default = /*#__PURE__*/ _plugin_vue_export_helper_default(_sfc_main$8, [["ssrRender", _sfc_ssrRender$2]]);
// resources/assets/imgs/pr0p0ll.png
var pr0p0ll_default = "/build/assets/pr0p0ll-B9F1rtTo.png";
// resources/js/components/Header.vue
var _sfc_main$7 = {
	__name: "Header",
	__ssrInlineRender: true,
	setup(__props) {
		return (_ctx, _push, _parent, _attrs) => {
			_push(`<header${ssrRenderAttrs(_attrs)}><div class="absolute top-2 right-0 left-0 z-40 pt-14">`);
			_push(ssrRenderComponent(Container_default, null, {
				default: withCtx((_, _push, _parent, _scopeId) => {
					if (_push) {
						_push(`<div class="flex items-center justify-between"${_scopeId}>`);
						_push(ssrRenderComponent(unref(Link), {
							href: "/",
							class: "flex items-center gap-2 text-xl font-medium text-[#f2f5f4] sm:text-2xl"
						}, {
							default: withCtx((_, _push, _parent, _scopeId) => {
								if (_push) _push(`<img alt="pr0p0ll Logo" title="pr0p0ll Logo"${ssrRenderAttr("src", unref(pr0p0ll_default))} class="aspect-square h-10 w-auto sm:h-12"${_scopeId}> pr0p0ll `);
								else return [createVNode("img", {
									alt: "pr0p0ll Logo",
									title: "pr0p0ll Logo",
									src: unref(pr0p0ll_default),
									class: "aspect-square h-10 w-auto sm:h-12"
								}, null, 8, ["src"]), createTextVNode(" pr0p0ll ")];
							}),
							_: 1
						}, _parent, _scopeId));
						_push(`<div class="flex items-center gap-x-8"${_scopeId}>`);
						if (!_ctx.$page.props.auth.user?.id) {
							_push(`<a href="/login"${_scopeId}>`);
							_push(ssrRenderComponent(Pr0Button_default, null, {
								default: withCtx((_, _push, _parent, _scopeId) => {
									if (_push) _push(` Login mit pr0gramm `);
									else return [createTextVNode(" Login mit pr0gramm ")];
								}),
								_: 1
							}, _parent, _scopeId));
							_push(`</a>`);
						} else _push(`<!---->`);
						if (_ctx.$page.props.auth.user?.id) {
							_push(`<a href="/login"${_scopeId}>`);
							_push(ssrRenderComponent(Pr0Button_default, null, {
								default: withCtx((_, _push, _parent, _scopeId) => {
									if (_push) _push(` Zu den Umfragen `);
									else return [createTextVNode(" Zu den Umfragen ")];
								}),
								_: 1
							}, _parent, _scopeId));
							_push(`</a>`);
						} else _push(`<!---->`);
						_push(`</div></div>`);
					} else return [createVNode("div", { class: "flex items-center justify-between" }, [createVNode(unref(Link), {
						href: "/",
						class: "flex items-center gap-2 text-xl font-medium text-[#f2f5f4] sm:text-2xl"
					}, {
						default: withCtx(() => [createVNode("img", {
							alt: "pr0p0ll Logo",
							title: "pr0p0ll Logo",
							src: unref(pr0p0ll_default),
							class: "aspect-square h-10 w-auto sm:h-12"
						}, null, 8, ["src"]), createTextVNode(" pr0p0ll ")]),
						_: 1
					}), createVNode("div", { class: "flex items-center gap-x-8" }, [!_ctx.$page.props.auth.user?.id ? (openBlock(), createBlock("a", {
						key: 0,
						href: "/login"
					}, [createVNode(Pr0Button_default, null, {
						default: withCtx(() => [createTextVNode(" Login mit pr0gramm ")]),
						_: 1
					})])) : createCommentVNode("", true), _ctx.$page.props.auth.user?.id ? (openBlock(), createBlock("a", {
						key: 1,
						href: "/login"
					}, [createVNode(Pr0Button_default, null, {
						default: withCtx(() => [createTextVNode(" Zu den Umfragen ")]),
						_: 1
					})])) : createCommentVNode("", true)])])];
				}),
				_: 1
			}, _parent));
			_push(`</div></header>`);
		};
	}
};
var _sfc_setup$7 = _sfc_main$7.setup;
_sfc_main$7.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/Header.vue");
	return _sfc_setup$7 ? _sfc_setup$7(props, ctx) : void 0;
};
// resources/js/components/FooterElement.vue
var _sfc_main$6 = {
	__name: "FooterElement",
	__ssrInlineRender: true,
	setup(__props) {
		return (_ctx, _push, _parent, _attrs) => {
			const _directive_motion = resolveDirective("motion");
			_push(`<footer${ssrRenderAttrs(mergeProps({
				class: "mx-auto mt-24 w-full max-w-7xl px-6 sm:pt-32 lg:px-8 lg:pt-40",
				initial: {
					opacity: 0,
					y: 24
				},
				visibleOnce: {
					opacity: 1,
					y: 0
				},
				delay: 100
			}, _attrs, ssrGetDirectiveProps(_ctx, _directive_motion)))}><div class="mx-auto max-w-2xl lg:max-w-none"><div style="opacity:1;transform:none;"><div class="grid grid-cols-1 gap-x-8 gap-y-16 lg:grid-cols-2"><nav><ul role="list" class="grid grid-cols-2 gap-8 sm:grid-cols-3"><li><div class="font-display text-sm font-semibold tracking-wider text-[#f2f5f4]"> Rechtliches </div><ul role="list" class="mt-4 text-sm text-[#f2f5f4]/80"><li class="mt-4">`);
			_push(ssrRenderComponent(unref(Link), {
				class: "transition hover:text-[#f2f5f4]",
				href: "/impressum"
			}, {
				default: withCtx((_, _push, _parent, _scopeId) => {
					if (_push) _push(`Impressum `);
					else return [createTextVNode("Impressum ")];
				}),
				_: 1
			}, _parent));
			_push(`</li><li class="mt-4">`);
			_push(ssrRenderComponent(unref(Link), {
				class: "transition hover:text-[#f2f5f4]",
				href: "/datenschutz"
			}, {
				default: withCtx((_, _push, _parent, _scopeId) => {
					if (_push) _push(`Datenschutz`);
					else return [createTextVNode("Datenschutz")];
				}),
				_: 1
			}, _parent));
			_push(`</li><li class="mt-4"><a class="transition hover:text-[#f2f5f4]" href="/nutzungsbedingungen">Nutzungsbedingungen</a></li></ul></li><li><div class="font-display text-sm font-semibold tracking-wider text-[#f2f5f4]"> Hilfe </div><ul role="list" class="mt-4 text-sm text-[#f2f5f4]/80"><li class="mt-4"><a class="transition hover:text-[#f2f5f4]" href="/">FAQ</a></li><li class="mt-4"><a class="transition hover:text-[#f2f5f4]" href="/">Diskussionen</a></li><li class="mt-4"><a class="transition hover:text-[#f2f5f4]" href="/">Auswertungen</a></li></ul></li><li><div class="font-display text-sm font-semibold tracking-wider text-[#f2f5f4]"> Kontakt </div><ul role="list" class="mt-4 text-sm text-[#f2f5f4]/80"><li class="mt-4"><a class="transition hover:text-[#f2f5f4]" href="https://pr0gramm.com/inbox/messages/PimmelmannJones">PimmelmannJones (pr0gramm)</a></li><li class="mt-4"><a class="transition hover:text-[#f2f5f4]" href="mailto:info@pr0p0ll.com">E-Mail</a></li></ul></li></ul></nav><div class="flex lg:justify-end"><form class="max-w-sm"><h2 class="font-display text-sm font-semibold tracking-wider text-[#f2f5f4]"> Lass einen Stern auf GitHub da </h2><p class="mt-4 text-sm text-[#f2f5f4]/80"> Zeige, dass dir das Projekt gefällt und gib dem Repo einen Stern </p><a target="_blank" href="https://github.com/Tschucki/pr0p0ll" class="mt-6 flex aspect-video h-12 w-full items-center justify-center gap-4 rounded-xl bg-pr0gramm-500 font-semibold text-white transition hover:bg-neutral-800 hover:bg-pr0gramm-500/80"><span class="tracking-wide">Liebe teilen</span><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"></path></svg></a></form></div></div><div class="mt-24 mb-20 flex flex-wrap items-center justify-between gap-x-6 gap-y-4 pt-12"><a aria-label="Home" href="/" class="flex items-center gap-2 font-medium text-[#f2f5f4]"><img alt="pr0p0ll Logo" title="pr0p0ll Logo"${ssrRenderAttr("src", unref(pr0p0ll_default))} class="aspect-square h-4 w-auto sm:h-8"> pr0p0ll </a><p class="text-sm text-[#f2f5f4]">ԅ(≖‿≖ԅ)</p></div></div></div></footer>`);
		};
	}
};
var _sfc_setup$6 = _sfc_main$6.setup;
_sfc_main$6.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/FooterElement.vue");
	return _sfc_setup$6 ? _sfc_setup$6(props, ctx) : void 0;
};
// resources/js/Layouts/Layout.vue
var _sfc_main$5 = {
	__name: "Layout",
	__ssrInlineRender: true,
	props: {
		title: String,
		description: String
	},
	setup(__props) {
		return (_ctx, _push, _parent, _attrs) => {
			_push(`<div${ssrRenderAttrs(_attrs)}>`);
			_push(ssrRenderComponent(unref(Head), null, {
				default: withCtx((_, _push, _parent, _scopeId) => {
					if (_push) _push(`<title${_scopeId}>${ssrInterpolate(__props.title)}</title><meta name="description"${ssrRenderAttr("content", __props.description)}${_scopeId}>`);
					else return [createVNode("title", null, toDisplayString(__props.title), 1), createVNode("meta", {
						name: "description",
						content: __props.description
					}, null, 8, ["content"])];
				}),
				_: 1
			}, _parent));
			_push(ssrRenderComponent(_sfc_main$7, null, null, _parent));
			_push(`<div class="relative flex flex-auto overflow-hidden bg-[#161618] pt-14"><div class="relative isolate flex w-full flex-col pt-9"><svg aria-hidden="true" class="absolute inset-x-0 -top-14 -z-10 h-[1000px] w-full [mask-image:linear-gradient(to_bottom_left,white_40%,transparent_50%)] fill-[transparent] stroke-[#f2f5f4]/20"><rect width="100%" height="100%" fill="url(#:rd:)" stroke-width="0"></rect><svg x="50%" y="-96" stroke-width="0" class="overflow-visible"><path transform="translate(64 160)" d="M45.119 4.5a11.5 11.5 0 0 0-11.277 9.245l-25.6 128C6.82 148.861 12.262 155.5 19.52 155.5h63.366a11.5 11.5 0 0 0 11.277-9.245l25.6-128c1.423-7.116-4.02-13.755-11.277-13.755H45.119Z"></path><path transform="translate(128 320)" d="M45.119 4.5a11.5 11.5 0 0 0-11.277 9.245l-25.6 128C6.82 148.861 12.262 155.5 19.52 155.5h63.366a11.5 11.5 0 0 0 11.277-9.245l25.6-128c1.423-7.116-4.02-13.755-11.277-13.755H45.119Z"></path><path transform="translate(288 480)" d="M45.119 4.5a11.5 11.5 0 0 0-11.277 9.245l-25.6 128C6.82 148.861 12.262 155.5 19.52 155.5h63.366a11.5 11.5 0 0 0 11.277-9.245l25.6-128c1.423-7.116-4.02-13.755-11.277-13.755H45.119Z"></path><path transform="translate(512 320)" d="M45.119 4.5a11.5 11.5 0 0 0-11.277 9.245l-25.6 128C6.82 148.861 12.262 155.5 19.52 155.5h63.366a11.5 11.5 0 0 0 11.277-9.245l25.6-128c1.423-7.116-4.02-13.755-11.277-13.755H45.119Z"></path><path transform="translate(544 640)" d="M45.119 4.5a11.5 11.5 0 0 0-11.277 9.245l-25.6 128C6.82 148.861 12.262 155.5 19.52 155.5h63.366a11.5 11.5 0 0 0 11.277-9.245l25.6-128c1.423-7.116-4.02-13.755-11.277-13.755H45.119Z"></path><path transform="translate(320 800)" d="M45.119 4.5a11.5 11.5 0 0 0-11.277 9.245l-25.6 128C6.82 148.861 12.262 155.5 19.52 155.5h63.366a11.5 11.5 0 0 0 11.277-9.245l25.6-128c1.423-7.116-4.02-13.755-11.277-13.755H45.119Z"></path></svg><defs><pattern id=":rd:" width="96" height="480" x="50%" patternUnits="userSpaceOnUse" patternTransform="translate(0 -96)" fill="none"><path d="M128 0 98.572 147.138A16 16 0 0 1 82.883 160H13.117a16 16 0 0 0-15.69 12.862l-26.855 134.276A16 16 0 0 1-45.117 320H-116M64-160 34.572-12.862A16 16 0 0 1 18.883 0h-69.766a16 16 0 0 0-15.69 12.862l-26.855 134.276A16 16 0 0 1-109.117 160H-180M192 160l-29.428 147.138A15.999 15.999 0 0 1 146.883 320H77.117a16 16 0 0 0-15.69 12.862L34.573 467.138A16 16 0 0 1 18.883 480H-52M-136 480h58.883a16 16 0 0 0 15.69-12.862l26.855-134.276A16 16 0 0 1-18.883 320h69.766a16 16 0 0 0 15.69-12.862l26.855-134.276A16 16 0 0 1 109.117 160H192M-72 640h58.883a16 16 0 0 0 15.69-12.862l26.855-134.276A16 16 0 0 1 45.117 480h69.766a15.999 15.999 0 0 0 15.689-12.862l26.856-134.276A15.999 15.999 0 0 1 173.117 320H256M-200 320h58.883a15.999 15.999 0 0 0 15.689-12.862l26.856-134.276A16 16 0 0 1-82.883 160h69.766a16 16 0 0 0 15.69-12.862L29.427 12.862A16 16 0 0 1 45.117 0H128"></path></pattern></defs></svg><main class="mb-6 w-full flex-auto">`);
			ssrRenderSlot(_ctx.$slots, "default", {}, null, _push, _parent);
			_push(`</main></div></div>`);
			_push(ssrRenderComponent(_sfc_main$6, null, null, _parent));
			_push(`</div>`);
		};
	}
};
var _sfc_setup$5 = _sfc_main$5.setup;
_sfc_main$5.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Layouts/Layout.vue");
	return _sfc_setup$5 ? _sfc_setup$5(props, ctx) : void 0;
};
// resources/js/Pages/Frontend/Imprint.vue
var Imprint_exports = /* @__PURE__ */ __exportAll({ default: () => _sfc_main$4 });
var _sfc_main$4 = /*@__PURE__*/ Object.assign({ layout: (h, page) => h(_sfc_main$5, { title: "Impressum - pr0p0ll" }, () => page) }, {
	__name: "Imprint",
	__ssrInlineRender: true,
	props: { imprint: String },
	setup(__props) {
		return (_ctx, _push, _parent, _attrs) => {
			const _directive_motion = resolveDirective("motion");
			_push(`<div${ssrRenderAttrs(mergeProps({ class: "mx-auto mt-24 max-w-7xl px-6 sm:mt-32 md:mt-56 lg:px-8" }, _attrs))}><div class="mx-auto max-w-2xl lg:max-w-none"><div${ssrRenderAttrs(mergeProps({
				class: "max-w-3xl",
				initial: {
					opacity: 0,
					y: 100
				},
				enter: {
					opacity: 1,
					y: 0,
					scale: 1
				},
				delay: 150
			}, ssrGetDirectiveProps(_ctx, _directive_motion)))}><h1 class="font-display text-5xl font-medium tracking-tight [text-wrap:balance] text-[#f2f5f4] sm:text-7xl"> Impressum </h1></div></div><div class="prose mt-16 prose-invert prose-p:text-[#f2f5f4]/80">${__props.imprint ?? ""}</div></div>`);
		};
	}
});
var _sfc_setup$4 = _sfc_main$4.setup;
_sfc_main$4.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Frontend/Imprint.vue");
	return _sfc_setup$4 ? _sfc_setup$4(props, ctx) : void 0;
};
// resources/js/components/FeatureBlock.vue
var _sfc_main$3 = { name: "FeatureBlock" };
function _sfc_ssrRender$1(_ctx, _push, _parent, _attrs, $props, $setup, $data, $options) {
	const _directive_motion = resolveDirective("motion");
	_push(`<div${ssrRenderAttrs(mergeProps({
		class: "flex",
		style: {
			"opacity": "1",
			"transform": "none"
		}
	}, _attrs))}><div${ssrRenderAttrs(mergeProps({
		enter: {
			opacity: 1,
			y: 0,
			scale: 1
		},
		hovered: { scale: 1.1 },
		delay: 100,
		class: "relative flex w-full flex-col rounded-3xl p-6 ring-1 ring-[#f2f5f4] transition sm:p-8"
	}, ssrGetDirectiveProps(_ctx, _directive_motion)))}><div class="pointer-events-none font-medium text-[#f2f5f4]">`);
	ssrRenderSlot(_ctx.$slots, "image", {}, null, _push, _parent);
	_push(`</div><h2 class="font-display pointer-events-none mt-6 text-2xl font-semibold text-[#f2f5f4]">`);
	ssrRenderSlot(_ctx.$slots, "feature", {}, null, _push, _parent);
	_push(`</h2><p class="pointer-events-none mt-4 text-base text-[#f2f5f4]/80">`);
	ssrRenderSlot(_ctx.$slots, "description", {}, null, _push, _parent);
	_push(`</p></div></div>`);
}
var _sfc_setup$3 = _sfc_main$3.setup;
_sfc_main$3.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/FeatureBlock.vue");
	return _sfc_setup$3 ? _sfc_setup$3(props, ctx) : void 0;
};
var FeatureBlock_default = /*#__PURE__*/ _plugin_vue_export_helper_default(_sfc_main$3, [["ssrRender", _sfc_ssrRender$1]]);
// resources/js/Pages/Frontend/Landing.vue
var Landing_exports = /* @__PURE__ */ __exportAll({ default: () => Landing_default });
var _sfc_main$2 = {
	name: "Landing",
	components: { FeatureBlock: FeatureBlock_default },
	layout: (h, page) => h(_sfc_main$5, {
		title: "pr0p0ll - Umfragen für pr0gramm Nutzer",
		description: "Ein Reboot der alten pr0p0ll-Plattform für pr0gramm-Nutzer, um Umfragen zu erstellen und zu beantworten. Das Projekt ist Open-Source und wird von Tschucki maintaint"
	}, () => page),
	props: {
		userCount: String,
		pollCount: String
	},
	methods: { scrollToFeatures: () => {
		document.getElementById("aktuelle-features").scrollIntoView({ behavior: "smooth" });
	} }
};
function _sfc_ssrRender(_ctx, _push, _parent, _attrs, $props, $setup, $data, $options) {
	const _component_FeatureBlock = resolveComponent("FeatureBlock");
	const _directive_motion = resolveDirective("motion");
	_push(`<!--[--><div class="mx-auto mt-24 max-w-7xl px-6 sm:mt-32 md:mt-56 lg:px-8"><div class="mx-auto max-w-2xl lg:max-w-none"><div${ssrRenderAttrs(mergeProps({
		class: "max-w-3xl",
		initial: {
			opacity: 0,
			y: 100
		},
		enter: {
			opacity: 1,
			y: 0,
			scale: 1
		},
		delay: 150
	}, ssrGetDirectiveProps(_ctx, _directive_motion)))}><h1 class="font-display text-5xl font-medium tracking-tight [text-wrap:balance] text-[#f2f5f4] sm:text-7xl"> pr0p0ll ist zurück! </h1><p class="mt-6 text-xl text-[#f2f5f4]/80"> Ein Reboot der alten pr0p0ll-Plattform für <a href="https://pr0gramm.com">pr0gramm</a>-Nutzer, um Umfragen zu erstellen und zu beantworten. Das Projekt ist komplett Open-Source und ist auf <a href="https://github.com/tschucki/pr0p0ll" target="_blank">GitHub</a> einsehbar </p></div></div><div class="mx-auto mt-16 max-w-7xl lg:px-8"><div class="mx-auto max-w-2xl lg:max-w-none"><div><dl class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:auto-cols-fr lg:grid-flow-col lg:grid-cols-none"><a${ssrRenderAttrs(mergeProps({
		href: "https://github.com/Tschucki",
		target: "_blank",
		initial: {
			opacity: 0,
			y: 100
		},
		enter: {
			opacity: 1,
			y: 0,
			scale: 1
		},
		delay: 300
	}, ssrGetDirectiveProps(_ctx, _directive_motion)))}><div class="relative flex flex-col-reverse pl-8 before:absolute before:top-0 before:left-0 before:h-6 before:w-px before:bg-[#f2f5f4] after:absolute after:top-8 after:bottom-0 after:left-0 after:w-px after:bg-[#f2f5f4]/20" style="opacity:1;transform:none;"><dt class="mt-2 text-base text-[#f2f5f4]/80">Maintainer</dt><dd class="font-display text-3xl font-semibold text-[#f2f5f4] sm:text-4xl"> Tschucki </dd></div></a><div${ssrRenderAttrs(mergeProps({
		initial: {
			opacity: 0,
			y: 100
		},
		enter: {
			opacity: 1,
			y: 0,
			scale: 1
		},
		delay: 500,
		class: "relative flex flex-col-reverse pl-8 before:absolute before:top-0 before:left-0 before:h-6 before:w-px before:bg-[#f2f5f4] after:absolute after:top-8 after:bottom-0 after:left-0 after:w-px after:bg-[#f2f5f4]/20",
		style: {
			"opacity": "1",
			"transform": "none"
		}
	}, ssrGetDirectiveProps(_ctx, _directive_motion)))}><dt class="mt-2 text-base text-[#f2f5f4]/80"> Bisher erstelle Umfragen </dt><dd class="font-display text-3xl font-semibold text-[#f2f5f4] sm:text-4xl">${ssrInterpolate($props.pollCount)}</dd></div><div${ssrRenderAttrs(mergeProps({
		initial: {
			opacity: 0,
			y: 100
		},
		enter: {
			opacity: 1,
			y: 0,
			scale: 1
		},
		delay: 700,
		class: "relative flex flex-col-reverse pl-8 before:absolute before:top-0 before:left-0 before:h-6 before:w-px before:bg-[#f2f5f4] after:absolute after:top-8 after:bottom-0 after:left-0 after:w-px after:bg-[#f2f5f4]/20",
		style: {
			"opacity": "1",
			"transform": "none"
		}
	}, ssrGetDirectiveProps(_ctx, _directive_motion)))}><dt class="mt-2 text-base text-[#f2f5f4]/80">Aktive Nutzer</dt><dd class="font-display text-3xl font-semibold text-[#f2f5f4] sm:text-4xl">${ssrInterpolate($props.userCount)}</dd></div></dl></div></div></div><div${ssrRenderAttrs(mergeProps({
		class: "mt-12 hidden cursor-pointer flex-col items-center gap-2 sm:flex",
		initial: {
			opacity: 0,
			y: 100
		},
		enter: {
			opacity: 1,
			y: 0,
			scale: 1
		},
		delay: 900
	}, ssrGetDirectiveProps(_ctx, _directive_motion)))}><p class="text-base text-[#f2f5f4]/80">Weiter</p><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-8 w-8 text-[#f2f5f4]"><path stroke-linecap="round" stroke-linejoin="round" d="m9 12.75 3 3m0 0 3-3m-3 3v-7.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path></svg></div></div><div${ssrRenderAttrs(mergeProps({
		id: "aktuelle-features",
		class: "mx-auto max-w-7xl px-6 pt-20 sm:mt-32 sm:py-32 lg:px-8",
		initial: {
			opacity: 0,
			y: 24
		},
		visibleOnce: {
			opacity: 1,
			y: 0,
			scale: 1
		},
		delay: 300
	}, ssrGetDirectiveProps(_ctx, _directive_motion)))}><div class="mx-auto max-w-2xl lg:max-w-none"><div class="max-w-2xl" style="opacity:1;transform:none;"><h2><span class="font-display block text-4xl font-medium tracking-tight [text-wrap:balance] text-[#f2f5f4] sm:text-5xl">Aktuelle Features und Neuerungen</span></h2><div class="mt-6 text-xl text-[#f2f5f4]/80"><p> Hier eine kurze Liste an Neuerungen, die das neue pr0p0ll mitbringt. Das Projekt befindet sich in stetiger Entwicklung und ist offen für jegliche Kritik und Hilfe </p></div></div></div></div><div class="mx-auto mt-16 max-w-7xl px-6 lg:px-8"><div class="mx-auto max-w-2xl lg:max-w-none"><div class="grid grid-cols-1 gap-8 lg:grid-cols-3">`);
	_push(ssrRenderComponent(_component_FeatureBlock, mergeProps({
		initial: {
			opacity: 0,
			x: 24
		},
		visibleOnce: {
			opacity: 1,
			x: 0
		},
		delay: 200
	}, ssrGetDirectiveProps(_ctx, _directive_motion)), {
		image: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(`UI/UX`);
			else return [createTextVNode("UI/UX")];
		}),
		feature: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(`Form-Builder`);
			else return [createTextVNode("Form-Builder")];
		}),
		description: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(` Der Form-Builder ermöglicht es euch, Umfragen mit verschiedenen Fragetypen und Antworttypen zusammenzustellen.<br${_scopeId}><br${_scopeId}>So könnt ihr euch eure Umfragen auch schon vor Veröffentlichung anschauen. `);
			else return [
				createTextVNode(" Der Form-Builder ermöglicht es euch, Umfragen mit verschiedenen Fragetypen und Antworttypen zusammenzustellen."),
				createVNode("br"),
				createVNode("br"),
				createTextVNode("So könnt ihr euch eure Umfragen auch schon vor Veröffentlichung anschauen. ")
			];
		}),
		_: 1
	}, _parent));
	_push(ssrRenderComponent(_component_FeatureBlock, mergeProps({
		initial: {
			opacity: 0,
			x: 24
		},
		visibleOnce: {
			opacity: 1,
			x: 0
		},
		delay: 300
	}, ssrGetDirectiveProps(_ctx, _directive_motion)), {
		image: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(`UI/UX`);
			else return [createTextVNode("UI/UX")];
		}),
		feature: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(`Zielgruppen definieren`);
			else return [createTextVNode("Zielgruppen definieren")];
		}),
		description: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(` Ihr könnt eure Umfragen nun auch für noch spezifischere Zielgruppen freigeben. Ihr könnt das Geschlecht, das Alter und die Region des pr0gramm-Nutzers definieren, der an eure Umfrage teilnehmen darf. <br${_scopeId}><br${_scopeId}> Man sieht auch wie viele Nutzer in eure Zielgruppe fallen. `);
			else return [
				createTextVNode(" Ihr könnt eure Umfragen nun auch für noch spezifischere Zielgruppen freigeben. Ihr könnt das Geschlecht, das Alter und die Region des pr0gramm-Nutzers definieren, der an eure Umfrage teilnehmen darf. "),
				createVNode("br"),
				createVNode("br"),
				createTextVNode(" Man sieht auch wie viele Nutzer in eure Zielgruppe fallen. ")
			];
		}),
		_: 1
	}, _parent));
	_push(ssrRenderComponent(_component_FeatureBlock, mergeProps({
		initial: {
			opacity: 0,
			x: 24
		},
		visibleOnce: {
			opacity: 1,
			x: 0
		},
		delay: 400
	}, ssrGetDirectiveProps(_ctx, _directive_motion)), {
		image: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(`UX`);
			else return [createTextVNode("UX")];
		}),
		feature: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(`O-Auth`);
			else return [createTextVNode("O-Auth")];
		}),
		description: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(` Ihr könnt euch nun direkt mit eurem pr0gramm-Account auf pr0p0ll anmelden. Ihr braucht euch also kein neues Konto bei pr0p0ll anzulegen. `);
			else return [createTextVNode(" Ihr könnt euch nun direkt mit eurem pr0gramm-Account auf pr0p0ll anmelden. Ihr braucht euch also kein neues Konto bei pr0p0ll anzulegen. ")];
		}),
		_: 1
	}, _parent));
	_push(ssrRenderComponent(_component_FeatureBlock, mergeProps({
		initial: {
			opacity: 0,
			x: 24
		},
		visibleOnce: {
			opacity: 1,
			x: 0
		},
		delay: 450
	}, ssrGetDirectiveProps(_ctx, _directive_motion)), {
		image: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(`UX`);
			else return [createTextVNode("UX")];
		}),
		feature: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(`Benachrichtigungen`);
			else return [createTextVNode("Benachrichtigungen")];
		}),
		description: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(` Alle Nutzer haben die Möglichkeit Benachrichtigungen für relevante Ereignisse zu aktivieren. So werdet ihr über neue Umfragen, abgeschlossene Umfragen und Antworten auf eure Umfragen benachrichtigt. `);
			else return [createTextVNode(" Alle Nutzer haben die Möglichkeit Benachrichtigungen für relevante Ereignisse zu aktivieren. So werdet ihr über neue Umfragen, abgeschlossene Umfragen und Antworten auf eure Umfragen benachrichtigt. ")];
		}),
		_: 1
	}, _parent));
	_push(ssrRenderComponent(_component_FeatureBlock, mergeProps({
		initial: {
			opacity: 0,
			x: 24
		},
		visibleOnce: {
			opacity: 1,
			x: 0
		},
		delay: 500
	}, ssrGetDirectiveProps(_ctx, _directive_motion)), {
		image: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(`Nice-To-Haves`);
			else return [createTextVNode("Nice-To-Haves")];
		}),
		feature: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(`Bewertung von Umfragen`);
			else return [createTextVNode("Bewertung von Umfragen")];
		}),
		description: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(` Am Ende einer Umfrage könnt ihr diese bewerten. So können andere Nutzer sehen, wie gut eure Umfrage war und ihr könnt sehen, wie gut eure Umfragen im Vergleich zu anderen Umfragen abgeschnitten haben. `);
			else return [createTextVNode(" Am Ende einer Umfrage könnt ihr diese bewerten. So können andere Nutzer sehen, wie gut eure Umfrage war und ihr könnt sehen, wie gut eure Umfragen im Vergleich zu anderen Umfragen abgeschnitten haben. ")];
		}),
		_: 1
	}, _parent));
	_push(ssrRenderComponent(_component_FeatureBlock, mergeProps({
		initial: {
			opacity: 0,
			x: 24
		},
		visibleOnce: {
			opacity: 1,
			x: 0
		},
		delay: 550
	}, ssrGetDirectiveProps(_ctx, _directive_motion)), {
		image: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(`Mehr`);
			else return [createTextVNode("Mehr")];
		}),
		feature: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(`Alle Features`);
			else return [createTextVNode("Alle Features")];
		}),
		description: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(` Hier findet ihr eine Liste aller Features, die das neue pr0p0ll mitbringt. `);
			else return [createTextVNode(" Hier findet ihr eine Liste aller Features, die das neue pr0p0ll mitbringt. ")];
		}),
		_: 1
	}, _parent));
	_push(`</div></div></div><!--]-->`);
}
var _sfc_setup$2 = _sfc_main$2.setup;
_sfc_main$2.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Frontend/Landing.vue");
	return _sfc_setup$2 ? _sfc_setup$2(props, ctx) : void 0;
};
var Landing_default = /*#__PURE__*/ _plugin_vue_export_helper_default(_sfc_main$2, [["ssrRender", _sfc_ssrRender]]);
// resources/js/Pages/Frontend/Privacy.vue
var Privacy_exports = /* @__PURE__ */ __exportAll({ default: () => _sfc_main$1 });
var _sfc_main$1 = /*@__PURE__*/ Object.assign({ layout: (h, page) => h(_sfc_main$5, { title: "Datenschutzerklärung - pr0p0ll" }, () => page) }, {
	__name: "Privacy",
	__ssrInlineRender: true,
	props: { privacy: String },
	setup(__props) {
		return (_ctx, _push, _parent, _attrs) => {
			const _directive_motion = resolveDirective("motion");
			_push(`<div${ssrRenderAttrs(mergeProps({ class: "mx-auto mt-24 max-w-7xl px-6 sm:mt-32 md:mt-56 lg:px-8" }, _attrs))}><div class="mx-auto max-w-2xl lg:max-w-none"><div${ssrRenderAttrs(mergeProps({
				class: "max-w-3xl",
				initial: {
					opacity: 0,
					y: 100
				},
				enter: {
					opacity: 1,
					y: 0,
					scale: 1
				},
				delay: 150
			}, ssrGetDirectiveProps(_ctx, _directive_motion)))}><h1 class="font-display text-5xl font-medium tracking-tight [text-wrap:balance] text-[#f2f5f4] sm:text-7xl"><span class="hidden sm:flex">Datenschutzerklärung</span><span class="flex sm:hidden">Datenschutz-erklärung</span></h1></div></div><div class="prose mt-16 prose-invert prose-p:text-[#f2f5f4]/80">${__props.privacy ?? ""}</div></div>`);
		};
	}
});
var _sfc_setup$1 = _sfc_main$1.setup;
_sfc_main$1.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Frontend/Privacy.vue");
	return _sfc_setup$1 ? _sfc_setup$1(props, ctx) : void 0;
};
// resources/js/Pages/Frontend/Terms.vue
var Terms_exports = /* @__PURE__ */ __exportAll({ default: () => _sfc_main });
var _sfc_main = /*@__PURE__*/ Object.assign({ layout: (h, page) => h(_sfc_main$5, { title: "Nutzungsbedingungen - pr0p0ll" }, () => page) }, {
	__name: "Terms",
	__ssrInlineRender: true,
	props: { terms: String },
	setup(__props) {
		return (_ctx, _push, _parent, _attrs) => {
			const _directive_motion = resolveDirective("motion");
			_push(`<div${ssrRenderAttrs(mergeProps({ class: "mx-auto mt-24 max-w-7xl px-6 sm:mt-32 md:mt-56 lg:px-8" }, _attrs))}><div class="mx-auto max-w-2xl lg:max-w-none"><div${ssrRenderAttrs(mergeProps({
				class: "max-w-3xl",
				initial: {
					opacity: 0,
					y: 100
				},
				enter: {
					opacity: 1,
					y: 0,
					scale: 1
				},
				delay: 150
			}, ssrGetDirectiveProps(_ctx, _directive_motion)))}><h1 class="font-display text-5xl font-medium tracking-tight [text-wrap:balance] text-[#f2f5f4] sm:text-7xl"><span class="hidden sm:flex">Nutzungsbedingungen</span><span class="flex sm:hidden">Nutzungs-bedingungen</span></h1></div></div><div class="prose mt-16 prose-invert prose-p:text-[#f2f5f4]/80">${__props.terms ?? ""}</div></div>`);
		};
	}
});
var _sfc_setup = _sfc_main.setup;
_sfc_main.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Frontend/Terms.vue");
	return _sfc_setup ? _sfc_setup(props, ctx) : void 0;
};
// resources/js/ssr.js
createServer((page) => createInertiaApp({
	page,
	render: renderToString,
	resolve: (name) => {
		return (/* #__PURE__ */ Object.assign({
			"./Pages/Frontend/Imprint.vue": Imprint_exports,
			"./Pages/Frontend/Landing.vue": Landing_exports,
			"./Pages/Frontend/Privacy.vue": Privacy_exports,
			"./Pages/Frontend/Terms.vue": Terms_exports
		}))[`./Pages/${name}.vue`];
	},
	setup({ App, props, plugin }) {
		return createSSRApp({ render: () => h(App, props) }).use(plugin).use(MotionPlugin);
	}
}));
export {};
