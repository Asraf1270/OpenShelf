<script>
    function getDescriptionField() {
        return document.getElementById('bookDescription');
    }

    function previewCover(input) {
        const preview = document.getElementById('coverPreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;">`;
                preview.classList.remove('cover-placeholder');
                preview.classList.add('cover-preview');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function toggleDiscountInput() {
        const type = document.getElementById('discountTypeSelect')?.value || 'none';
        const wrapper = document.getElementById('discountValueWrapper');
        const label = document.getElementById('discountValueLabel');
        const input = document.getElementById('discountValueInput');
        if (!wrapper || !label || !input) return;

        if (type === 'percent') {
            wrapper.style.display = 'block';
            label.textContent = 'Discount Percentage (%)';
            input.placeholder = 'e.g. 15';
            input.max = '99';
        } else if (type === 'flat') {
            wrapper.style.display = 'block';
            label.textContent = 'Discount Amount (৳ BDT)';
            input.placeholder = 'e.g. 50';
            input.removeAttribute('max');
        } else {
            wrapper.style.display = 'none';
            input.value = '';
        }
    }

    function updateFinalPrice() {
        const priceEl = document.getElementById('sellPriceInput');
        const typeEl = document.getElementById('discountTypeSelect');
        const valEl = document.getElementById('discountValueInput');
        const previewEl = document.getElementById('finalPricePreview');
        if (!priceEl || !previewEl) return;

        const price = Math.max(0, parseFloat(priceEl.value) || 0);
        const type = typeEl?.value || 'none';
        const discountVal = Math.max(0, parseFloat(valEl?.value) || 0);

        let finalPrice = price;
        if (type === 'percent' && discountVal > 0) {
            const pct = Math.min(99, discountVal);
            finalPrice = Math.max(0, price * (1 - pct / 100));
        } else if (type === 'flat' && discountVal > 0) {
            finalPrice = Math.max(0, price - discountVal);
        }

        const formatted = Number.isInteger(finalPrice) ? finalPrice.toFixed(0) : finalPrice.toFixed(2);
        previewEl.textContent = `৳${formatted}`;
    }

    function updateCharCount(textarea) {
        const count = textarea.value.length;
        const max = 5000;
        const counter = document.getElementById('charCount');
        if (!counter) return;
        counter.textContent = `${count}/${max} characters`;
        if (count > max * 0.9) counter.classList.add('danger'), counter.classList.remove('warning');
        else if (count > max * 0.75) counter.classList.add('warning'), counter.classList.remove('danger');
        else counter.classList.remove('warning', 'danger');
        updateDescriptionPreview();
    }

    function escapeHtml(text) {
        return text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function wrapSelection(before, after) {
        const textarea = getDescriptionField();
        if (!textarea) return;
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const selected = textarea.value.substring(start, end);
        const replacement = before + (selected || 'text') + after;
        textarea.value = textarea.value.substring(0, start) + replacement + textarea.value.substring(end);
        textarea.focus();
        textarea.setSelectionRange(start + before.length, start + before.length + (selected.length || 4));
        updateCharCount(textarea);
    }

    function formatHeading(level) {
        const textarea = getDescriptionField();
        if (!textarea) return;
        const value = textarea.value;
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const startOfLine = value.lastIndexOf('\n', start - 1) + 1;
        const endOfLine = value.indexOf('\n', end);
        const lineEnd = endOfLine === -1 ? value.length : endOfLine;
        const lines = value.substring(startOfLine, lineEnd).split('\n');
        const prefix = '#'.repeat(Math.max(1, Math.min(level, 6))) + ' ';
        const replacement = lines.map(line => line.trim() === '' ? line : prefix + line.replace(/^#{1,6}\s+/, '')).join('\n');
        textarea.value = value.substring(0, startOfLine) + replacement + value.substring(lineEnd);
        textarea.focus();
        textarea.setSelectionRange(startOfLine, startOfLine + replacement.length);
        updateCharCount(textarea);
    }

    function renderMarkdown(text) {
        if (!text.trim()) {
            return '<div class="empty-preview">Preview will appear here.</div>';
        }
        const prepared = escapeHtml(text)
            .replace(/(^|\n)##\s+(.*)/g, '$1<h2>$2</h2>')
            .replace(/(^|\n)#\s+(.*)/g, '$1<h1>$2</h1>')
            .replace(/(^|\n)&gt;\s+(.*)/g, '$1<blockquote>$2</blockquote>')
            .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
            .replace(/\*(?!\s)([^*\n]+?)(?<!\s)\*/g, '<em>$1</em>');
        return prepared
            .split(/\n\s*\n/)
            .map(block => {
                const trimmed = block.trim();
                if (!trimmed) return '';
                if (/^<(h[12]|blockquote)/.test(trimmed)) return trimmed;
                return `<p>${trimmed.replace(/\n/g, '<br>')}</p>`;
            })
            .filter(Boolean)
            .join('');
    }

    function updateDescriptionPreview() {
        const textarea = getDescriptionField();
        const preview = document.getElementById('descriptionPreview');
        if (!textarea || !preview) return;
        preview.innerHTML = renderMarkdown(textarea.value);
    }

    function togglePreview() {
        const preview = document.getElementById('descriptionPreview');
        if (!preview) return;
        preview.classList.toggle('active');
        if (preview.classList.contains('active')) {
            updateDescriptionPreview();
        }
    }

    function clearDescription() {
        const textarea = getDescriptionField();
        if (!textarea) return;
        if (textarea.value && confirm('Clear the description?')) {
            textarea.value = '';
            updateCharCount(textarea);
        }
    }

    function toggleMoreInfo(event) {
        event.preventDefault();
        const moreInfoSection = document.getElementById('moreInfoSection');
        const toggleBtn = document.getElementById('toggleMoreBtn');
        moreInfoSection.classList.toggle('hidden');
        toggleBtn.classList.toggle('collapsed');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const desc = getDescriptionField();
        if (desc) updateCharCount(desc);
        toggleDiscountInput();
        updateFinalPrice();
    });
</script>
