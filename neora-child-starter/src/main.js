/**
 * Neora Studio — lightweight progressive enhancement source.
 */
export const NEORA_CHILD_VERSION = '0.2.0';

export function bootNeoraChild(root = document) {
  if (!root || !root.documentElement) return false;
  root.documentElement.setAttribute('data-neora-child-ready', '1');

  const targets = root.querySelectorAll?.('.ns-project, .ns-service, .ns-feature-item, .ns-process-step') || [];
  if ('IntersectionObserver' in globalThis && !globalThis.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    targets.forEach((item) => {
      item.classList.add('will-reveal');
      observer.observe(item);
    });
  }
  return true;
}

if (typeof document !== 'undefined') bootNeoraChild(document);
