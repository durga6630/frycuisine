document.addEventListener('DOMContentLoaded', function () {
  const html = document.documentElement;
  html.classList.add('dark');

  handlePaginationWrappers();
});

function handlePaginationWrappers() {
  const pagination = document.querySelector('.pagination, .page-numbers, nav.navigation');
  if (!pagination) return;

  pagination.querySelectorAll('a, span').forEach(function (el) {
    el.classList.add(
      'inline-flex', 'items-center', 'justify-center',
      'w-10', 'h-10', 'rounded-full',
      'font-body', 'text-label-lg',
      'transition-colors', 'mx-1'
    );

    if (el.classList.contains('current') || el.classList.contains('dots')) {
      el.classList.remove('text-on-surface-variant', 'hover:bg-surface-variant');
      el.classList.add('bg-primary-container', 'text-on-primary-fixed-variant');
    } else {
      el.classList.add('text-on-surface-variant', 'hover:bg-surface-variant');
    }
  });
}
