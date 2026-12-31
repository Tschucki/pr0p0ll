import { createBlock, createSSRApp, createTextVNode, createVNode, h, mergeProps, openBlock, resolveComponent, resolveDirective, toDisplayString, unref, useSSRContext, withCtx } from "vue";
import { ssrGetDirectiveProps, ssrInterpolate, ssrRenderAttr, ssrRenderAttrs, ssrRenderClass, ssrRenderComponent, ssrRenderList, ssrRenderSlot, ssrRenderStyle } from "vue/server-renderer";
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
var _sfc_main$12 = { name: "Container" };
function _sfc_ssrRender$4(_ctx, _push, _parent, _attrs, $props, $setup, $data, $options) {
	_push(`<div${ssrRenderAttrs(mergeProps({ class: "relative mx-auto max-w-7xl px-6 lg:px-8" }, _attrs))}><div class="mx-auto max-w-2xl lg:max-w-none">`);
	ssrRenderSlot(_ctx.$slots, "default", {}, null, _push, _parent);
	_push(`</div></div>`);
}
var _sfc_setup$12 = _sfc_main$12.setup;
_sfc_main$12.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/Container.vue");
	return _sfc_setup$12 ? _sfc_setup$12(props, ctx) : void 0;
};
var Container_default = /*#__PURE__*/ _plugin_vue_export_helper_default(_sfc_main$12, [["ssrRender", _sfc_ssrRender$4]]);
// resources/js/components/Pr0Button.vue
var _sfc_main$11 = {
	name: "Pr0Button",
	props: {
		href: {
			type: String,
			required: true
		},
		large: Boolean
	}
};
function _sfc_ssrRender$3(_ctx, _push, _parent, _attrs, $props, $setup, $data, $options) {
	_push(`<a${ssrRenderAttrs(mergeProps({
		href: $props.href,
		class: [$props.large ? "px-6 py-3 text-base" : "px-4 py-1.5 text-sm", "inline-flex items-center justify-center rounded-lg bg-pr0gramm-500 font-semibold text-white transition hover:bg-pr0gramm-600 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-pr0gramm-400"]
	}, _attrs))}>`);
	ssrRenderSlot(_ctx.$slots, "default", {}, null, _push, _parent);
	_push(`</a>`);
}
var _sfc_setup$11 = _sfc_main$11.setup;
_sfc_main$11.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/Pr0Button.vue");
	return _sfc_setup$11 ? _sfc_setup$11(props, ctx) : void 0;
};
var Pr0Button_default = /*#__PURE__*/ _plugin_vue_export_helper_default(_sfc_main$11, [["ssrRender", _sfc_ssrRender$3]]);
// resources/assets/imgs/pr0p0ll.png
var pr0p0ll_default = "/build/assets/pr0p0ll-B9F1rtTo.png";
// resources/js/components/Header.vue
var _sfc_main$10 = {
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
						if (_ctx.$page.props.auth.user?.id) _push(ssrRenderComponent(Pr0Button_default, { href: "/pr0p0ll" }, {
							default: withCtx((_, _push, _parent, _scopeId) => {
								if (_push) _push(` Zu den Umfragen `);
								else return [createTextVNode(" Zu den Umfragen ")];
							}),
							_: 1
						}, _parent, _scopeId));
						else _push(ssrRenderComponent(Pr0Button_default, { href: "/login" }, {
							default: withCtx((_, _push, _parent, _scopeId) => {
								if (_push) _push(` Login mit pr0gramm `);
								else return [createTextVNode(" Login mit pr0gramm ")];
							}),
							_: 1
						}, _parent, _scopeId));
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
					}), createVNode("div", { class: "flex items-center gap-x-8" }, [_ctx.$page.props.auth.user?.id ? (openBlock(), createBlock(Pr0Button_default, {
						key: 0,
						href: "/pr0p0ll"
					}, {
						default: withCtx(() => [createTextVNode(" Zu den Umfragen ")]),
						_: 1
					})) : (openBlock(), createBlock(Pr0Button_default, {
						key: 1,
						href: "/login"
					}, {
						default: withCtx(() => [createTextVNode(" Login mit pr0gramm ")]),
						_: 1
					}))])])];
				}),
				_: 1
			}, _parent));
			_push(`</div></header>`);
		};
	}
};
var _sfc_setup$10 = _sfc_main$10.setup;
_sfc_main$10.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/Header.vue");
	return _sfc_setup$10 ? _sfc_setup$10(props, ctx) : void 0;
};
// resources/js/components/FooterElement.vue
var _sfc_main$9 = {
	__name: "FooterElement",
	__ssrInlineRender: true,
	setup(__props) {
		return (_ctx, _push, _parent, _attrs) => {
			_push(`<footer${ssrRenderAttrs(mergeProps({ class: "mx-auto mt-16 w-full max-w-7xl px-6 sm:mt-24 lg:px-8" }, _attrs))}><div class="mx-auto max-w-2xl lg:max-w-none"><div style="opacity:1;transform:none;"><div class="grid grid-cols-1 gap-x-8 gap-y-16 lg:grid-cols-2"><nav><ul role="list" class="grid grid-cols-2 gap-8 sm:grid-cols-3"><li><div class="font-display text-sm font-semibold tracking-wider text-[#f2f5f4]"> Rechtliches </div><ul role="list" class="mt-4 text-sm text-[#f2f5f4]/80"><li class="mt-4">`);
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
			_push(`</li><li class="mt-4"><a class="transition hover:text-[#f2f5f4]" href="/nutzungsbedingungen">Nutzungsbedingungen</a></li></ul></li><li><div class="font-display text-sm font-semibold tracking-wider text-[#f2f5f4]"> Hilfe </div><ul role="list" class="mt-4 text-sm text-[#f2f5f4]/80"><li class="mt-4"><a class="transition hover:text-[#f2f5f4]" href="/#faq">FAQ</a></li><li class="mt-4"><a class="transition hover:text-[#f2f5f4]" href="/#umfragen">Offene Umfragen</a></li><li class="mt-4"><a class="transition hover:text-[#f2f5f4]" href="https://discord.gg/ysgsTmKeye" target="_blank" rel="noopener">Discord</a></li></ul></li><li><div class="font-display text-sm font-semibold tracking-wider text-[#f2f5f4]"> Kontakt </div><ul role="list" class="mt-4 text-sm text-[#f2f5f4]/80"><li class="mt-4"><a class="transition hover:text-[#f2f5f4]" href="https://pr0gramm.com/inbox/messages/PimmelmannJones">PimmelmannJones (pr0gramm)</a></li><li class="mt-4"><a class="transition hover:text-[#f2f5f4]" href="mailto:info@pr0p0ll.com">E-Mail</a></li></ul></li></ul></nav><div class="flex lg:justify-end"><div class="max-w-sm"><h2 class="font-display text-sm font-semibold tracking-wider text-[#f2f5f4]"> Lass einen Stern auf GitHub da </h2><p class="mt-4 text-sm text-[#f2f5f4]/80"> Zeige, dass dir das Projekt gefällt und gib dem Repo einen Stern </p><a target="_blank" href="https://github.com/Tschucki/pr0p0ll" class="mt-6 flex aspect-video h-12 w-full items-center justify-center gap-4 rounded-xl bg-pr0gramm-500 font-semibold text-white transition hover:bg-pr0gramm-600"><span class="tracking-wide">Liebe teilen</span><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"></path></svg></a></div></div></div><div class="mt-12 mb-12 flex flex-wrap items-center justify-between gap-x-6 gap-y-4"><a aria-label="Home" href="/" class="flex items-center gap-2 font-medium text-[#f2f5f4]"><img alt="pr0p0ll Logo" title="pr0p0ll Logo"${ssrRenderAttr("src", unref(pr0p0ll_default))} class="aspect-square h-4 w-auto sm:h-8"> pr0p0ll </a><p class="text-sm text-[#f2f5f4]">ԅ(≖‿≖ԅ)</p></div></div></div></footer>`);
		};
	}
};
var _sfc_setup$9 = _sfc_main$9.setup;
_sfc_main$9.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/FooterElement.vue");
	return _sfc_setup$9 ? _sfc_setup$9(props, ctx) : void 0;
};
// resources/js/Layouts/Layout.vue
var _sfc_main$8 = {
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
			_push(ssrRenderComponent(_sfc_main$10, null, null, _parent));
			_push(`<div class="relative flex flex-auto overflow-hidden bg-[#161618] pt-14"><div class="relative isolate flex w-full flex-col pt-9"><svg aria-hidden="true" class="absolute inset-x-0 -top-14 -z-10 h-[1000px] w-full [mask-image:linear-gradient(to_bottom_left,white_40%,transparent_50%)] fill-[transparent] stroke-[#f2f5f4]/20"><rect width="100%" height="100%" fill="url(#:rd:)" stroke-width="0"></rect><svg x="50%" y="-96" stroke-width="0" class="overflow-visible"><path transform="translate(64 160)" d="M45.119 4.5a11.5 11.5 0 0 0-11.277 9.245l-25.6 128C6.82 148.861 12.262 155.5 19.52 155.5h63.366a11.5 11.5 0 0 0 11.277-9.245l25.6-128c1.423-7.116-4.02-13.755-11.277-13.755H45.119Z"></path><path transform="translate(128 320)" d="M45.119 4.5a11.5 11.5 0 0 0-11.277 9.245l-25.6 128C6.82 148.861 12.262 155.5 19.52 155.5h63.366a11.5 11.5 0 0 0 11.277-9.245l25.6-128c1.423-7.116-4.02-13.755-11.277-13.755H45.119Z"></path><path transform="translate(288 480)" d="M45.119 4.5a11.5 11.5 0 0 0-11.277 9.245l-25.6 128C6.82 148.861 12.262 155.5 19.52 155.5h63.366a11.5 11.5 0 0 0 11.277-9.245l25.6-128c1.423-7.116-4.02-13.755-11.277-13.755H45.119Z"></path><path transform="translate(512 320)" d="M45.119 4.5a11.5 11.5 0 0 0-11.277 9.245l-25.6 128C6.82 148.861 12.262 155.5 19.52 155.5h63.366a11.5 11.5 0 0 0 11.277-9.245l25.6-128c1.423-7.116-4.02-13.755-11.277-13.755H45.119Z"></path><path transform="translate(544 640)" d="M45.119 4.5a11.5 11.5 0 0 0-11.277 9.245l-25.6 128C6.82 148.861 12.262 155.5 19.52 155.5h63.366a11.5 11.5 0 0 0 11.277-9.245l25.6-128c1.423-7.116-4.02-13.755-11.277-13.755H45.119Z"></path><path transform="translate(320 800)" d="M45.119 4.5a11.5 11.5 0 0 0-11.277 9.245l-25.6 128C6.82 148.861 12.262 155.5 19.52 155.5h63.366a11.5 11.5 0 0 0 11.277-9.245l25.6-128c1.423-7.116-4.02-13.755-11.277-13.755H45.119Z"></path></svg><defs><pattern id=":rd:" width="96" height="480" x="50%" patternUnits="userSpaceOnUse" patternTransform="translate(0 -96)" fill="none"><path d="M128 0 98.572 147.138A16 16 0 0 1 82.883 160H13.117a16 16 0 0 0-15.69 12.862l-26.855 134.276A16 16 0 0 1-45.117 320H-116M64-160 34.572-12.862A16 16 0 0 1 18.883 0h-69.766a16 16 0 0 0-15.69 12.862l-26.855 134.276A16 16 0 0 1-109.117 160H-180M192 160l-29.428 147.138A15.999 15.999 0 0 1 146.883 320H77.117a16 16 0 0 0-15.69 12.862L34.573 467.138A16 16 0 0 1 18.883 480H-52M-136 480h58.883a16 16 0 0 0 15.69-12.862l26.855-134.276A16 16 0 0 1-18.883 320h69.766a16 16 0 0 0 15.69-12.862l26.855-134.276A16 16 0 0 1 109.117 160H192M-72 640h58.883a16 16 0 0 0 15.69-12.862l26.855-134.276A16 16 0 0 1 45.117 480h69.766a15.999 15.999 0 0 0 15.689-12.862l26.856-134.276A15.999 15.999 0 0 1 173.117 320H256M-200 320h58.883a15.999 15.999 0 0 0 15.689-12.862l26.856-134.276A16 16 0 0 1-82.883 160h69.766a16 16 0 0 0 15.69-12.862L29.427 12.862A16 16 0 0 1 45.117 0H128"></path></pattern></defs></svg><main class="mb-6 w-full flex-auto">`);
			ssrRenderSlot(_ctx.$slots, "default", {}, null, _push, _parent);
			_push(`</main></div></div>`);
			_push(ssrRenderComponent(_sfc_main$9, null, null, _parent));
			_push(`</div>`);
		};
	}
};
var _sfc_setup$8 = _sfc_main$8.setup;
_sfc_main$8.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Layouts/Layout.vue");
	return _sfc_setup$8 ? _sfc_setup$8(props, ctx) : void 0;
};
// resources/js/Pages/Frontend/Imprint.vue
var Imprint_exports = /* @__PURE__ */ __exportAll({ default: () => _sfc_main$7 });
var _sfc_main$7 = /*@__PURE__*/ Object.assign({ layout: (h, page) => h(_sfc_main$8, { title: "Impressum - pr0p0ll" }, () => page) }, {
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
var _sfc_setup$7 = _sfc_main$7.setup;
_sfc_main$7.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Frontend/Imprint.vue");
	return _sfc_setup$7 ? _sfc_setup$7(props, ctx) : void 0;
};
// resources/js/components/FaqElement.vue
var _sfc_main$6 = {
	name: "FaqElement",
	props: { question: String }
};
function _sfc_ssrRender$2(_ctx, _push, _parent, _attrs, $props, $setup, $data, $options) {
	_push(`<details${ssrRenderAttrs(mergeProps({ class: "group border-t border-[#f2f5f4]/15 last:border-b" }, _attrs))}><summary class="flex cursor-pointer list-none items-center justify-between gap-6 py-5 text-lg font-medium text-[#f2f5f4] transition hover:text-pr0gramm-400 focus-visible:outline-2 focus-visible:outline-pr0gramm-400 [&amp;::-webkit-details-marker]:hidden">${ssrInterpolate($props.question)} <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-5 w-5 shrink-0 transition group-open:rotate-45"><path stroke-linecap="round" d="M12 5v14M5 12h14"></path></svg></summary><div class="max-w-2xl pb-6 text-[#f2f5f4]/80">`);
	ssrRenderSlot(_ctx.$slots, "default", {}, null, _push, _parent);
	_push(`</div></details>`);
}
var _sfc_setup$6 = _sfc_main$6.setup;
_sfc_main$6.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/FaqElement.vue");
	return _sfc_setup$6 ? _sfc_setup$6(props, ctx) : void 0;
};
// resources/js/components/FAQ.vue
var _sfc_main$5 = {
	name: "FAQ",
	components: { FaqElement: /*#__PURE__*/ _plugin_vue_export_helper_default(_sfc_main$6, [["ssrRender", _sfc_ssrRender$2]]) }
};
function _sfc_ssrRender$1(_ctx, _push, _parent, _attrs, $props, $setup, $data, $options) {
	const _component_FaqElement = resolveComponent("FaqElement");
	_push(`<section${ssrRenderAttrs(mergeProps({
		id: "faq",
		class: "grid scroll-mt-10 gap-x-16 gap-y-8 lg:grid-cols-[1fr_2fr]"
	}, _attrs))}><h2 class="text-3xl font-medium tracking-tight text-[#f2f5f4] sm:text-4xl"> Häufige Fragen </h2><div>`);
	_push(ssrRenderComponent(_component_FaqElement, { question: "Was brauche ich, um mitzumachen?" }, {
		default: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(` Nur deinen pr0gramm-Account. Du meldest dich direkt über pr0gramm an und brauchst kein eigenes Konto oder Passwort bei pr0p0ll. `);
			else return [createTextVNode(" Nur deinen pr0gramm-Account. Du meldest dich direkt über pr0gramm an und brauchst kein eigenes Konto oder Passwort bei pr0p0ll. ")];
		}),
		_: 1
	}, _parent));
	_push(ssrRenderComponent(_component_FaqElement, { question: "Sind meine Antworten anonym?" }, {
		default: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(` Wer eine Umfrage erstellt, sieht nie, von welchem Account eine Antwort kommt. Einzige Ausnahme sind Freitext-Antworten: Die sind mit deinem Account verknüpft, damit Spam und Beleidigungen moderiert werden können. Einsehen kann das nur der Admin. `);
			else return [createTextVNode(" Wer eine Umfrage erstellt, sieht nie, von welchem Account eine Antwort kommt. Einzige Ausnahme sind Freitext-Antworten: Die sind mit deinem Account verknüpft, damit Spam und Beleidigungen moderiert werden können. Einsehen kann das nur der Admin. ")];
		}),
		_: 1
	}, _parent));
	_push(ssrRenderComponent(_component_FaqElement, { question: "Warum fragt ihr nach Alter, Geschlecht und Region?" }, {
		default: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(` Umfragen können auf eine Zielgruppe begrenzt werden. Ohne diese Angaben kannst du an solchen Umfragen nicht teilnehmen, an allen anderen schon. Ändern kannst du sie alle zwei Monate. `);
			else return [createTextVNode(" Umfragen können auf eine Zielgruppe begrenzt werden. Ohne diese Angaben kannst du an solchen Umfragen nicht teilnehmen, an allen anderen schon. Ändern kannst du sie alle zwei Monate. ")];
		}),
		_: 1
	}, _parent));
	_push(ssrRenderComponent(_component_FaqElement, { question: "Wann sehe ich die Ergebnisse?" }, {
		default: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(` Sobald die Umfrage beendet und der Beitrag dazu auf pr0gramm veröffentlicht ist. Gibt es keinen Beitrag, sind die Ergebnisse zwei Wochen nach dem Ende auf pr0p0ll sichtbar. `);
			else return [createTextVNode(" Sobald die Umfrage beendet und der Beitrag dazu auf pr0gramm veröffentlicht ist. Gibt es keinen Beitrag, sind die Ergebnisse zwei Wochen nach dem Ende auf pr0p0ll sichtbar. ")];
		}),
		_: 1
	}, _parent));
	_push(ssrRenderComponent(_component_FaqElement, { question: "Wird meine Umfrage sofort veröffentlicht?" }, {
		default: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(` Nein, das Team schaut kurz drüber. Wird sie abgelehnt, bekommst du eine Begründung, kannst sie überarbeiten und erneut einreichen. `);
			else return [createTextVNode(" Nein, das Team schaut kurz drüber. Wird sie abgelehnt, bekommst du eine Begründung, kannst sie überarbeiten und erneut einreichen. ")];
		}),
		_: 1
	}, _parent));
	_push(`</div></section>`);
}
var _sfc_setup$5 = _sfc_main$5.setup;
_sfc_main$5.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/FAQ.vue");
	return _sfc_setup$5 ? _sfc_setup$5(props, ctx) : void 0;
};
var FAQ_default = /*#__PURE__*/ _plugin_vue_export_helper_default(_sfc_main$5, [["ssrRender", _sfc_ssrRender$1]]);
// resources/js/components/OpenPollList.vue
var _sfc_main$4 = {
	__name: "OpenPollList",
	__ssrInlineRender: true,
	props: { polls: {
		type: Array,
		required: true
	} },
	setup(__props) {
		return (_ctx, _push, _parent, _attrs) => {
			_push(`<section${ssrRenderAttrs(mergeProps({
				id: "umfragen",
				class: "scroll-mt-10"
			}, _attrs))}><h2 class="text-3xl font-medium tracking-tight text-[#f2f5f4] sm:text-4xl"> Jetzt mitmachen </h2>`);
			if (__props.polls.length) {
				_push(`<ul class="mt-8"><!--[-->`);
				ssrRenderList(__props.polls, (poll) => {
					_push(`<li class="border-t border-[#f2f5f4]/15 last:border-b"><a${ssrRenderAttr("href", poll.url)} class="group flex items-center justify-between gap-6 py-5 focus-visible:outline-2 focus-visible:outline-pr0gramm-400"><span class="min-w-0"><span class="block text-lg font-medium break-words text-[#f2f5f4] transition group-hover:text-pr0gramm-400">${ssrInterpolate(poll.title)}</span><span class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-sm text-[#f2f5f4]/70"><span>${ssrInterpolate(poll.category)}</span><span>${ssrInterpolate(poll.questionCount)}</span><span>${ssrInterpolate(poll.participantCount)}</span><span>${ssrInterpolate(poll.endsIn)}</span>`);
					if (poll.hasTargetGroup) _push(`<span>nur für eine Zielgruppe</span>`);
					else _push(`<!---->`);
					_push(`</span></span><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-6 w-6 shrink-0 text-[#f2f5f4]/70 transition group-hover:translate-x-1 group-hover:text-pr0gramm-400"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0-6-6m6 6-6 6"></path></svg></a></li>`);
				});
				_push(`<!--]--></ul>`);
			} else {
				_push(`<div class="mt-8 border-y border-[#f2f5f4]/15 py-10"><p class="text-lg text-[#f2f5f4]"> Gerade läuft keine Umfrage. Zeit für deine. </p>`);
				_push(ssrRenderComponent(Pr0Button_default, {
					href: "/pr0p0ll/my-polls/create",
					class: "mt-6"
				}, {
					default: withCtx((_, _push, _parent, _scopeId) => {
						if (_push) _push(` Umfrage erstellen `);
						else return [createTextVNode(" Umfrage erstellen ")];
					}),
					_: 1
				}, _parent));
				_push(`</div>`);
			}
			_push(`</section>`);
		};
	}
};
var _sfc_setup$4 = _sfc_main$4.setup;
_sfc_main$4.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/OpenPollList.vue");
	return _sfc_setup$4 ? _sfc_setup$4(props, ctx) : void 0;
};
// resources/js/components/PollResult.vue
var _sfc_main$3 = {
	__name: "PollResult",
	__ssrInlineRender: true,
	props: { result: {
		type: Object,
		required: true
	} },
	setup(__props) {
		return (_ctx, _push, _parent, _attrs) => {
			_push(`<figure${ssrRenderAttrs(mergeProps({ class: "flex flex-col gap-6 rounded-2xl bg-[#1d1d20] p-6 sm:p-8" }, _attrs))}><figcaption><p class="text-sm text-[#f2f5f4]/70"> Zuletzt ausgewertet: ${ssrInterpolate(__props.result.poll)}</p><p class="mt-2 text-2xl font-medium text-balance text-[#f2f5f4]">${ssrInterpolate(__props.result.question)}</p></figcaption><dl class="flex flex-col gap-4"><!--[-->`);
			ssrRenderList(__props.result.options, (option, index) => {
				_push(`<div><div class="flex items-baseline justify-between gap-4"><dt class="min-w-0 break-words text-[#f2f5f4]">${ssrInterpolate(option.label)}</dt><dd class="shrink-0 font-semibold text-[#f2f5f4]">${ssrInterpolate(option.formatted)}</dd></div><div class="mt-2 h-4 -skew-x-[11.3deg] rounded-sm bg-[#2b2b30]"><div class="${ssrRenderClass([index === 0 ? "bg-pr0gramm-500" : "bg-[#f2f5f4]/45", "h-full rounded-sm"])}" style="${ssrRenderStyle({ width: `${option.percentage}%` })}"></div></div></div>`);
			});
			_push(`<!--]--></dl><p class="text-sm text-[#f2f5f4]/70">${ssrInterpolate(__props.result.participants)} Teilnehmer · <a${ssrRenderAttr("href", __props.result.url)} target="_blank" rel="noopener" class="text-[#f2f5f4] underline decoration-pr0gramm-500 underline-offset-4 transition hover:text-pr0gramm-400">Ganze Auswertung auf pr0gramm</a></p></figure>`);
		};
	}
};
var _sfc_setup$3 = _sfc_main$3.setup;
_sfc_main$3.setup = (props, ctx) => {
	const ssrContext = useSSRContext();
	(ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/components/PollResult.vue");
	return _sfc_setup$3 ? _sfc_setup$3(props, ctx) : void 0;
};
// resources/js/Pages/Frontend/Landing.vue
var Landing_exports = /* @__PURE__ */ __exportAll({ default: () => Landing_default });
var _sfc_main$2 = {
	name: "Landing",
	components: {
		FAQ: FAQ_default,
		OpenPollList: _sfc_main$4,
		PollResult: _sfc_main$3,
		Pr0Button: Pr0Button_default
	},
	layout: (h, page) => h(_sfc_main$8, {
		title: "pr0p0ll - Umfragen für pr0gramm Nutzer",
		description: "Erstelle Umfragen für die pr0gramm-Community, mach bei anderen mit und sieh dir die Ergebnisse an. Kostenlos und Open Source."
	}, () => page),
	props: {
		userCount: String,
		pollCount: String,
		answerCount: String,
		openPolls: {
			type: Array,
			default: () => []
		},
		latestResult: {
			type: Object,
			default: null
		}
	},
	computed: { aStats() {
		return [
			{
				label: "Umfragen",
				value: this.pollCount
			},
			{
				label: "Antworten",
				value: this.answerCount
			},
			{
				label: "Nutzer",
				value: this.userCount
			}
		];
	} },
	created() {
		this.aSteps = [
			{
				title: "Fragen zusammenstellen",
				text: "Einzel- und Mehrfachauswahl, Ja/Nein oder Freitext. In der Vorschau siehst du alles so, wie es die Teilnehmer sehen."
			},
			{
				title: "Zielgruppe wählen",
				text: "Alle oder nur ein Teil: Alter, Geschlecht, Nationalität und Region. Du siehst sofort, wie viele Nutzer infrage kommen."
			},
			{
				title: "Ergebnisse posten",
				text: "Nach dem Ende wird aus den Antworten eine fertige Auswertung, die du direkt auf pr0gramm teilen kannst."
			}
		];
	}
};
function _sfc_ssrRender(_ctx, _push, _parent, _attrs, $props, $setup, $data, $options) {
	const _component_Pr0Button = resolveComponent("Pr0Button");
	const _component_PollResult = resolveComponent("PollResult");
	const _component_OpenPollList = resolveComponent("OpenPollList");
	const _component_FAQ = resolveComponent("FAQ");
	_push(`<div${ssrRenderAttrs(mergeProps({ class: "mx-auto flex max-w-7xl flex-col gap-24 px-6 pt-24 pb-16 sm:gap-32 sm:pt-32 lg:px-8" }, _attrs))}><section class="${ssrRenderClass([{ "lg:grid-cols-[1.1fr_1fr]": $props.latestResult }, "grid items-center gap-x-20 gap-y-16"])}"><div><h1 class="text-5xl font-semibold tracking-tight text-balance text-[#f2f5f4] [font-stretch:115%] sm:text-7xl"> Frag das pr0gramm. </h1><p class="mt-6 max-w-xl text-xl text-pretty text-[#f2f5f4]/80"> Erstelle Umfragen für die Community, mach bei anderen mit und sieh dir an, was wirklich gedacht wird. Kostenlos und <a href="https://github.com/Tschucki/pr0p0ll" target="_blank" rel="noopener" class="text-[#f2f5f4] underline decoration-pr0gramm-500 underline-offset-4 transition hover:text-pr0gramm-400">Open Source</a>. </p><div class="mt-10 flex flex-wrap items-center gap-x-8 gap-y-4">`);
	_push(ssrRenderComponent(_component_Pr0Button, {
		href: "/pr0p0ll/my-polls/create",
		large: ""
	}, {
		default: withCtx((_, _push, _parent, _scopeId) => {
			if (_push) _push(` Umfrage erstellen `);
			else return [createTextVNode(" Umfrage erstellen ")];
		}),
		_: 1
	}, _parent));
	_push(`<a href="#umfragen" class="font-semibold text-[#f2f5f4] underline decoration-pr0gramm-500 underline-offset-4 transition hover:text-pr0gramm-400">Offene Umfragen ansehen</a></div><dl class="mt-14 flex flex-wrap gap-x-12 gap-y-6"><!--[-->`);
	ssrRenderList($options.aStats, (stat) => {
		_push(`<div class="flex flex-col-reverse"><dt class="text-[#f2f5f4]/70">${ssrInterpolate(stat.label)}</dt><dd class="text-3xl font-semibold text-[#f2f5f4] sm:text-4xl">${ssrInterpolate(stat.value)}</dd></div>`);
	});
	_push(`<!--]--></dl></div>`);
	if ($props.latestResult) _push(ssrRenderComponent(_component_PollResult, { result: $props.latestResult }, null, _parent));
	else _push(`<!---->`);
	_push(`</section>`);
	_push(ssrRenderComponent(_component_OpenPollList, { polls: $props.openPolls }, null, _parent));
	_push(`<section><h2 class="text-3xl font-medium tracking-tight text-[#f2f5f4] sm:text-4xl"> So kommst du zu Antworten </h2><ol class="mt-10 grid gap-x-12 gap-y-10 lg:grid-cols-3"><!--[-->`);
	ssrRenderList(_ctx.aSteps, (step, index) => {
		_push(`<li><h3 class="flex items-center gap-4 text-xl font-medium text-[#f2f5f4]"><span class="flex h-9 w-8 shrink-0 -skew-x-[11.3deg] items-center justify-center rounded-md bg-pr0gramm-500 text-base font-semibold text-white"><span class="skew-x-[11.3deg]">${ssrInterpolate(index + 1)}</span></span> ${ssrInterpolate(step.title)}</h3><p class="mt-4 max-w-prose text-[#f2f5f4]/80">${ssrInterpolate(step.text)}</p></li>`);
	});
	_push(`<!--]--></ol></section>`);
	_push(ssrRenderComponent(_component_FAQ, null, null, _parent));
	_push(`</div>`);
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
var _sfc_main$1 = /*@__PURE__*/ Object.assign({ layout: (h, page) => h(_sfc_main$8, { title: "Datenschutzerklärung - pr0p0ll" }, () => page) }, {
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
var _sfc_main = /*@__PURE__*/ Object.assign({ layout: (h, page) => h(_sfc_main$8, { title: "Nutzungsbedingungen - pr0p0ll" }, () => page) }, {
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
