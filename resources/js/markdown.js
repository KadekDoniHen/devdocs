import DOMPurify from 'dompurify';

const SKIP_LINKIFY_SELECTOR = 'a, script, style, textarea, button, .mermaid-container, .code-copy-btn';
const URL_REGEX = /https?:\/\/[^\s<>"'`]+/gi;

/**
 * Sanitize rendered Markdown HTML while preserving Mermaid attributes and safe link/image attributes.
 */
export function sanitizeMarkdownHtml(rawHtml) {
    return DOMPurify.sanitize(rawHtml, {
        ADD_TAGS: ['div', 'svg', 'path', 'g', 'rect', 'circle', 'line', 'polygon', 'text'],
        ADD_ATTR: [
            'id',
            'class',
            'style',
            'viewBox',
            'd',
            'fill',
            'stroke',
            'stroke-width',
            'transform',
            'target',
            'rel',
            'loading',
            'decoding',
        ],
    });
}

/**
 * Split trailing punctuation or Markdown/chat wrappers from a matched URL while keeping balanced brackets.
 */
function splitTrailingPunctuation(rawUrl) {
    let url = rawUrl;
    let trailing = '';

    while (url.length > 0) {
        const lastChar = url[url.length - 1];

        if ('*_~,.;:!?'.includes(lastChar)) {
            trailing = lastChar + trailing;
            url = url.slice(0, -1);
            continue;
        }

        if (lastChar === ')') {
            const opens = (url.match(/\(/g) || []).length;
            const closes = (url.match(/\)/g) || []).length;
            if (closes > opens) {
                trailing = lastChar + trailing;
                url = url.slice(0, -1);
                continue;
            }
        }

        if (lastChar === ']') {
            const opens = (url.match(/\[/g) || []).length;
            const closes = (url.match(/\]/g) || []).length;
            if (closes > opens) {
                trailing = lastChar + trailing;
                url = url.slice(0, -1);
                continue;
            }
        }

        if (lastChar === '}') {
            const opens = (url.match(/\{/g) || []).length;
            const closes = (url.match(/\}/g) || []).length;
            if (closes > opens) {
                trailing = lastChar + trailing;
                url = url.slice(0, -1);
                continue;
            }
        }

        if (lastChar === '>') {
            trailing = lastChar + trailing;
            url = url.slice(0, -1);
            continue;
        }

        break;
    }

    return { url, trailing };
}

/**
 * Safely turn plain-text http/https URLs into clickable external links, including inside code blocks.
 */
export function linkifyUrls(rootElement) {
    if (!rootElement) {
        return;
    }

    rootElement.querySelectorAll('a[href]').forEach((anchor) => {
        const href = anchor.getAttribute('href') || '';
        if (/^https?:\/\//i.test(href)) {
            anchor.setAttribute('target', '_blank');
            anchor.setAttribute('rel', 'noopener noreferrer');
        }
    });

    const textNodes = [];
    const walker = document.createTreeWalker(rootElement, NodeFilter.SHOW_TEXT);

    let currentNode = walker.nextNode();
    while (currentNode) {
        const parent = currentNode.parentElement;
        if (
            parent &&
            currentNode.nodeValue &&
            URL_REGEX.test(currentNode.nodeValue) &&
            !parent.closest(SKIP_LINKIFY_SELECTOR)
        ) {
            textNodes.push(currentNode);
        }
        URL_REGEX.lastIndex = 0;
        currentNode = walker.nextNode();
    }

    textNodes.forEach((node) => {
        const text = node.nodeValue || '';
        URL_REGEX.lastIndex = 0;

        const fragment = document.createDocumentFragment();
        let lastIndex = 0;
        let hasReplacement = false;
        let match;

        while ((match = URL_REGEX.exec(text)) !== null) {
            const matchStart = match.index;
            const rawMatch = match[0];
            const { url, trailing } = splitTrailingPunctuation(rawMatch);

            if (matchStart > lastIndex) {
                fragment.appendChild(document.createTextNode(text.slice(lastIndex, matchStart)));
            }

            let isValidHttpUrl = false;
            try {
                const parsed = new URL(url);
                isValidHttpUrl = parsed.protocol === 'http:' || parsed.protocol === 'https:';
            } catch (_) {
                isValidHttpUrl = false;
            }

            if (isValidHttpUrl) {
                const link = document.createElement('a');
                link.href = url;
                link.textContent = url;
                link.target = '_blank';
                link.rel = 'noopener noreferrer';
                link.className = 'dd-autolink';
                fragment.appendChild(link);
                hasReplacement = true;
            } else {
                fragment.appendChild(document.createTextNode(url));
            }

            if (trailing) {
                fragment.appendChild(document.createTextNode(trailing));
            }

            lastIndex = matchStart + rawMatch.length;
        }

        if (!hasReplacement) {
            return;
        }

        if (lastIndex < text.length) {
            fragment.appendChild(document.createTextNode(text.slice(lastIndex)));
        }

        node.parentNode?.replaceChild(fragment, node);
    });
}

/**
 * Wait until all images inside a container finish loading or fail, capped by a timeout.
 */
export async function waitForImages(rootElement, timeoutMs = 4000) {
    if (!rootElement) {
        return;
    }

    const images = Array.from(rootElement.querySelectorAll('img'));
    if (images.length === 0) {
        return;
    }

    const pending = images.map((img) => {
        if (!img.hasAttribute('decoding')) {
            img.setAttribute('decoding', 'async');
        }

        if (img.complete) {
            return Promise.resolve();
        }

        return new Promise((resolve) => {
            const finish = () => resolve();
            img.addEventListener('load', finish, { once: true });
            img.addEventListener('error', finish, { once: true });
        });
    });

    await Promise.race([
        Promise.all(pending),
        new Promise((resolve) => setTimeout(resolve, timeoutMs)),
    ]);
}

/**
 * Attach a native modal dialog lightbox to document images for click-to-zoom inspection.
 */
export function setupImageLightbox(rootElement) {
    if (!rootElement) {
        return;
    }

    let dialog = document.getElementById('dd-image-lightbox');

    if (!dialog) {
        dialog = document.createElement('dialog');
        dialog.id = 'dd-image-lightbox';
        dialog.setAttribute('closedby', 'any');
        dialog.setAttribute('aria-label', 'Pratinjau gambar');
        dialog.className = 'p-0 bg-transparent border-0 max-w-[95vw] max-h-[95vh] m-auto overflow-visible';

        const frame = document.createElement('div');
        frame.className = 'bg-zinc-950 border border-zinc-800 rounded-lg overflow-hidden shadow-2xl flex flex-col max-w-[92vw] max-h-[92vh]';

        const header = document.createElement('div');
        header.className = 'flex items-center justify-between gap-4 px-4 py-2.5 border-b border-zinc-800 bg-zinc-900';

        const caption = document.createElement('p');
        caption.id = 'dd-lightbox-caption';
        caption.className = 'text-xs font-medium text-zinc-200 truncate';

        const closeForm = document.createElement('form');
        closeForm.method = 'dialog';

        const closeBtn = document.createElement('button');
        closeBtn.type = 'submit';
        closeBtn.className = 'px-2.5 py-1 text-xs font-medium text-zinc-200 hover:text-white bg-zinc-800 hover:bg-zinc-700 border border-zinc-700 rounded-md transition cursor-pointer';
        closeBtn.textContent = 'Tutup';
        closeForm.appendChild(closeBtn);

        header.appendChild(caption);
        header.appendChild(closeForm);

        const body = document.createElement('div');
        body.className = 'p-3 flex items-center justify-center overflow-auto bg-zinc-950';

        const previewImg = document.createElement('img');
        previewImg.id = 'dd-lightbox-img';
        previewImg.alt = '';
        previewImg.className = 'max-w-[88vw] max-h-[80vh] w-auto h-auto object-contain rounded';
        body.appendChild(previewImg);

        frame.appendChild(header);
        frame.appendChild(body);
        dialog.appendChild(frame);
        document.body.appendChild(dialog);

        // Light-dismiss fallback for browsers without closedBy support (e.g., Safari).
        if (!('closedBy' in HTMLDialogElement.prototype)) {
            let startedOnBackdrop = false;

            const isOutsideRect = (event) => {
                const rect = frame.getBoundingClientRect();
                return (
                    event.clientX < rect.left ||
                    event.clientX > rect.right ||
                    event.clientY < rect.top ||
                    event.clientY > rect.bottom
                );
            };

            dialog.addEventListener('pointerdown', (event) => {
                startedOnBackdrop = event.target === dialog || isOutsideRect(event);
            });

            dialog.addEventListener('pointerup', (event) => {
                if (startedOnBackdrop && (event.target === dialog || isOutsideRect(event))) {
                    dialog.close();
                }
                startedOnBackdrop = false;
            });
        }
    }

    const previewImg = document.getElementById('dd-lightbox-img');
    const caption = document.getElementById('dd-lightbox-caption');

    rootElement.querySelectorAll('img').forEach((img) => {
        if (img.closest('a') || img.dataset.lightboxBound === '1') {
            return;
        }

        img.dataset.lightboxBound = '1';
        img.classList.add('cursor-zoom-in');
        img.setAttribute('tabindex', '0');

        const openPreview = () => {
            if (!previewImg || !caption) {
                return;
            }
            const src = img.currentSrc || img.getAttribute('src') || '';
            const alt = img.getAttribute('alt') || 'Pratinjau gambar';
            previewImg.src = src;
            previewImg.alt = alt;
            caption.textContent = alt;
            dialog.showModal();
        };

        img.addEventListener('click', openPreview);
        img.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                openPreview();
            }
        });
    });
}
