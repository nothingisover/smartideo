(function (wp, strings) {
    'use strict';

    const { registerBlockType } = wp.blocks;
    const { useBlockProps } = wp.blockEditor;
    const { Button, Placeholder, Spinner, TextControl } = wp.components;
    const { createElement: h, RawHTML, useEffect, useState } = wp.element;

    function edit({ attributes, setAttributes }) {
        const blockProps = useBlockProps();
        const url = attributes.url.trim();
        const [previewUrl, setPreviewUrl] = useState('');
        const [result, setResult] = useState(null);
        const [retryAttempt, setRetryAttempt] = useState(0);
        const showPreview = url !== '' && previewUrl === url;

        useEffect(() => {
            if (!url) {
                return;
            }

            let active = true;
            const timer = window.setTimeout(() => {
                setResult((previous) => ({
                    url,
                    data: previous?.url === url ? previous.data : null,
                    retryable: previous?.url === url && previous.retryable,
                    loading: true,
                }));
                wp.apiFetch({
                    path: wp.url.addQueryArgs('/typembed/v1/preview', { url, render: showPreview }),
                }).then(
                    (data) => {
                        if (active) {
                            setResult({ url, data });
                        }
                    },
                    (error) => {
                        if (active) {
                            const unsupported = error.code === 'typembed_unsupported_url';
                            setResult({
                                url,
                                error: unsupported ? strings.block_invalid : strings.block_error,
                                retryable: !unsupported,
                            });
                        }
                    }
                );
            }, showPreview ? 0 : 300);

            return () => {
                active = false;
                window.clearTimeout(timer);
            };
        }, [url, showPreview, retryAttempt]);

        const current = url && result && result.url === url ? result : null;
        const player = current && current.data;
        const retryable = current && current.retryable;
        const previewVisible = Boolean(showPreview && player?.html);
        const status = player
            ? player.provider + ' · ' + (player.sourceMode ? strings.source_providers : strings.block_embed_mode)
            : current && current.error;
        return h('div', blockProps,
            h(Placeholder, {
                className: 'typembed-editor-panel',
                label: h('span', { className: 'typembed-editor-heading' },
                    h('span', null, 'Typembed'),
                    h('span', { className: 'typembed-editor-status', role: 'status' },
                        status,
                        current && current.loading && h(Spinner)
                    )
                ),
            },
                h('div', { className: 'typembed-editor-fields' },
                    h(TextControl, {
                        className: 'typembed-editor-url',
                        label: strings.block_url,
                        hideLabelFromVision: true,
                        placeholder: strings.block_url,
                        type: 'url',
                        __next40pxDefaultSize: true,
                        __nextHasNoMarginBottom: true,
                        value: attributes.url,
                        onChange: (value) => {
                            setPreviewUrl('');
                            setAttributes({ url: value });
                        },
                    }),
                    (player || retryable) && h(Button, {
                        className: 'typembed-editor-toggle',
                        variant: 'secondary',
                        __next40pxDefaultSize: true,
                        'aria-expanded': previewVisible,
                        disabled: Boolean(retryable && current.loading),
                        onClick: retryable
                            ? () => setRetryAttempt((attempt) => attempt + 1)
                            : () => setPreviewUrl(showPreview ? '' : url),
                    }, retryable ? strings.block_retry : showPreview ? strings.block_hide_preview : strings.block_preview)
                )
            ),
            previewVisible && h(RawHTML, { className: 'typembed-editor-preview' }, player.html)
        );
    }

    function save({ attributes }) {
        const blockProps = useBlockProps.save();
        const url = attributes.url.trim();
        if (!/^https?:\/\/[^\s]+$/i.test(url)) {
            return null;
        }
        return h('div', blockProps, h('a', { href: url }, url));
    }

    const blockName = 'typembed/media';

    registerBlockType(blockName, {
        title: 'Typembed',
        description: strings.block_description,
        category: 'embed',
        icon: 'format-video',
        edit,
        save,
    });

    // Place Typembed after the native Embed in the data layer so the grid and
    // keyboard navigation use the same order.
    wp.data.use(({ select }) => {
        const orderedLists = new WeakMap();
        const wrappedSelectors = new WeakMap();

        return {
            select(store) {
                const selectors = select(store);
                if ((store.name || store) !== 'core/block-editor' || !selectors?.getInserterItems) {
                    return selectors;
                }
                if (!wrappedSelectors.has(selectors)) {
                    const getInserterItems = (...args) => {
                        const items = selectors.getInserterItems(...args);
                        if (!orderedLists.has(items)) {
                            const embed = items.findIndex((item) => item.category === 'embed' && item.id === 'core/embed');
                            const typembed = items.findIndex((item) => item.category === 'embed' && item.id === blockName);
                            if (embed !== -1 && typembed !== -1 && typembed !== embed + 1) {
                                const ordered = items.slice();
                                const [item] = ordered.splice(typembed, 1);
                                ordered.splice(typembed < embed ? embed : embed + 1, 0, item);
                                orderedLists.set(items, ordered);
                            } else {
                                orderedLists.set(items, items);
                            }
                        }
                        return orderedLists.get(items);
                    };
                    wrappedSelectors.set(selectors, new Proxy(selectors, {
                        get: (target, key) => key === 'getInserterItems' ? getInserterItems : Reflect.get(target, key),
                    }));
                }
                return wrappedSelectors.get(selectors);
            },
        };
    });
})(window.wp, window.typembedMediaStrings);
