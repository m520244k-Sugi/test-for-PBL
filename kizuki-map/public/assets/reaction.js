'use strict';
for (const button of document.querySelectorAll('button.reaction')) {
  button.addEventListener('click', async () => {
    button.disabled = true;
    const data = new URLSearchParams({ post_id: button.dataset.id, kind: button.dataset.kind, csrf: window.KIZUKI.csrf });
    try {
      const response = await fetch('/api/react.php', { method: 'POST', body: data, credentials: 'same-origin' });
      if (!response.ok) throw new Error('評価できませんでした');
      const result = await response.json();
      button.querySelector('.reaction-label').textContent = (button.dataset.kind === 'like')
        ? (result.enabled ? 'いいね済み' : 'いいね') : (result.enabled ? '保存済み' : '保存');
      if (button.dataset.kind === 'like') button.querySelector('.likes-count').textContent = result.like_count;
    } catch (error) { alert(error.message); }
    finally { button.disabled = false; }
  });
}
