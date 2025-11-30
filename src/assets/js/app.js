document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('downloadForm');
    const urlInput = document.getElementById('urlInput');
    const downloadBtn = document.getElementById('downloadBtn');
    const resultsContainer = document.getElementById('results');
    const loadingContainer = document.getElementById('loading');
    const errorContainer = document.getElementById('errorMessage');
    const platformTabs = document.querySelectorAll('.platform-tab');
    const mobileMenuBtn = document.querySelector('.mobile-menu');
    const navLinks = document.querySelector('.nav-links');

    if (mobileMenuBtn && navLinks) {
        mobileMenuBtn.addEventListener('click', () => {
            navLinks.classList.toggle('open');
        });
    }

    platformTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            platformTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            
            const platform = tab.dataset.platform;
            const placeholders = {
                'all': 'Paste Instagram, YouTube, or TikTok link here...',
                'instagram': 'Paste Instagram video/reel link here...',
                'youtube': 'Paste YouTube video/shorts link here...',
                'tiktok': 'Paste TikTok video link here...'
            };
            urlInput.placeholder = placeholders[platform] || placeholders['all'];
        });
    });

    document.querySelectorAll('.faq-question').forEach(question => {
        question.addEventListener('click', () => {
            const item = question.parentElement;
            item.classList.toggle('open');
        });
    });

    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const url = urlInput.value.trim();
        
        if (!url) {
            showError('Please enter a valid URL');
            return;
        }
        
        hideError();
        hideResults();
        showLoading();
        downloadBtn.disabled = true;
        
        try {
            const response = await fetch('/api/download.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ url: url })
            });
            
            const data = await response.json();
            
            if (data.success) {
                displayResults(data.data);
            } else {
                showError(data.error || 'Failed to process the URL');
            }
        } catch (error) {
            console.error('Error:', error);
            showError('An error occurred. Please try again.');
        } finally {
            hideLoading();
            downloadBtn.disabled = false;
        }
    });

    function showLoading() {
        loadingContainer.classList.add('show');
    }

    function hideLoading() {
        loadingContainer.classList.remove('show');
    }

    function showError(message) {
        errorContainer.textContent = message;
        errorContainer.classList.add('show');
    }

    function hideError() {
        errorContainer.classList.remove('show');
    }

    function hideResults() {
        resultsContainer.classList.remove('show');
        resultsContainer.innerHTML = '';
    }

    function displayResults(data) {
        resultsContainer.innerHTML = '';
        
        const card = document.createElement('div');
        card.className = 'result-card';
        
        const platformClass = data.platform || 'instagram';
        const title = data.title || 'Media';
        const thumbnail = data.thumbnail || '';
        
        let headerHtml = `
            <div class="result-header">
                ${thumbnail ? `<img src="${escapeHtml(thumbnail)}" alt="Thumbnail" class="result-thumbnail" onerror="this.style.display='none'">` : ''}
                <div class="result-info">
                    <span class="platform-badge ${platformClass}">${platformClass}</span>
                    <h3>${escapeHtml(title)}</h3>
                    ${data.author ? `<p style="color: var(--text-secondary); font-size: 0.9rem;">By ${escapeHtml(data.author)}</p>` : ''}
                </div>
            </div>
        `;
        
        if (data.notice) {
            headerHtml += `<div style="background: rgba(102, 126, 234, 0.1); padding: 12px 16px; border-radius: 8px; margin-bottom: 15px; font-size: 0.9rem; color: var(--text-secondary);">${escapeHtml(data.notice)}</div>`;
        }
        
        let optionsHtml = '<div class="download-options">';
        
        if (data.links && data.links.length > 0) {
            data.links.forEach((link, index) => {
                const quality = link.quality || 'HD';
                const format = link.format || 'mp4';
                const type = link.type || 'video';
                const isExternal = link.external === true;
                
                if (isExternal) {
                    optionsHtml += `
                        <div class="download-option">
                            <div>
                                <div class="quality">${escapeHtml(format)}</div>
                                <div class="format">${escapeHtml(quality)}</div>
                            </div>
                            <a href="${escapeHtml(link.url)}" target="_blank" rel="noopener noreferrer">Open</a>
                        </div>
                    `;
                } else {
                    const safeFilename = (title || 'video').substring(0, 50).replace(/[^a-zA-Z0-9 ]/g, '') + '.' + format;
                    const proxyUrl = '/api/proxy.php?url=' + btoa(link.url) + '&filename=' + encodeURIComponent(safeFilename);
                    optionsHtml += `
                        <div class="download-option">
                            <div>
                                <div class="quality">${escapeHtml(quality)}</div>
                                <div class="format">${format.toUpperCase()} ${type}</div>
                            </div>
                            <a href="${proxyUrl}" download="${escapeHtml(safeFilename)}">Download</a>
                        </div>
                    `;
                }
            });
        }
        
        optionsHtml += '</div>';
        
        card.innerHTML = headerHtml + optionsHtml;
        resultsContainer.appendChild(card);
        resultsContainer.classList.add('show');
    }

    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    urlInput.addEventListener('paste', () => {
        setTimeout(() => {
            if (urlInput.value.trim()) {
                form.dispatchEvent(new Event('submit'));
            }
        }, 100);
    });
});
