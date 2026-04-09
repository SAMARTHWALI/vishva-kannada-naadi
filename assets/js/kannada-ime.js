/**
 * VKN Kannada IME - Pro Google Transliteration Version (Definitive)
 * Uses Google Input Tools API for industry-standard accuracy.
 * Robustly integrated with TinyMCE 6 and Standard HTML Inputs.
 */

const KannadaTranslit = (function() {
    return {
        getGoogleSuggestions: async function(word) {
            if (!word || word.length < 1) return [];
            try {
                const response = await fetch(`https://inputtools.google.com/request?itc=kn-t-i0-und&num=5&cp=0&cs=1&ie=utf-8&oe=utf-8&app=test&text=${encodeURIComponent(word.toLowerCase())}`);
                const data = await response.json();
                if (data[0] === 'SUCCESS' && data[1] && data[1][0] && data[1][0][1]) {
                    return data[1][0][1];
                }
            } catch (e) {
                console.warn("Kannada IME: API Error", e);
            }
            return [];
        }
    };
})();

const VKN_IME = (function() {
    let menuEl = null;

    function createInstance(el, toggleId, isTiny = false, editorObj = null) {
        let currentWord = "";
        let currentSuggestions = [];
        let debounceTimer = null;

        function showMenu(x, y, candidates) {
            if (!menuEl) {
                menuEl = document.createElement('div');
                Object.assign(menuEl.style, {
                    position: 'absolute',
                    backgroundColor: '#fff',
                    border: '1px solid #ccc',
                    boxShadow: '0 10px 40px rgba(0,0,0,0.2)',
                    zIndex: '2147483647', // Maximum z-index
                    borderRadius: '12px',
                    padding: '8px',
                    minWidth: '220px',
                    fontFamily: "'Inter', 'Noto Sans Kannada', sans-serif",
                    display: 'none'
                });
                document.body.appendChild(menuEl);
            }
            
            currentSuggestions = candidates;
            menuEl.innerHTML = candidates.map((c, i) => `
                <div class="ime-item" data-index="${i}" style="padding: 12px 18px; cursor: pointer; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f8f9fa; font-size: 1.2rem; color: #111; font-weight: 500;">
                    <span>${c}</span>
                    <span style="color:#888; background: #eee; padding: 2px 8px; border-radius: 4px; font-size: 0.8rem;">${i+1}</span>
                </div>
            `).join('');

            menuEl.querySelectorAll('.ime-item').forEach(item => {
                item.onmouseenter = () => item.style.backgroundColor = '#f1f5f9';
                item.onmouseleave = () => item.style.backgroundColor = '#fff';
                item.onmousedown = (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    select(parseInt(item.dataset.index));
                };
            });

            menuEl.style.left = x + 'px';
            menuEl.style.top = y + 'px';
            menuEl.style.display = 'block';
        }

        function select(idx) {
            const result = currentSuggestions[idx];
            if (!result) return;

            if (isTiny && editorObj) {
                // Focus the editor purely before selection
                editorObj.focus();
                // Select the characters of the currentWord and replace them
                for (let i = 0; i < currentWord.length; i++) {
                    editorObj.execCommand('delete');
                }
                editorObj.insertContent(result + " ");
            } else if (el) {
                const start = el.selectionStart;
                const end = el.selectionEnd;
                const before = el.value.substring(0, start - currentWord.length);
                const after = el.value.substring(end);
                el.value = before + result + " " + after;
                const newPos = before.length + result.length + 1;
                el.setSelectionRange(newPos, newPos);
                el.focus();
            }

            hideMenu();
        }

        function hideMenu() {
            if (menuEl) menuEl.style.display = 'none';
            currentWord = "";
            currentSuggestions = [];
        }

        async function handleKey(e) {
            const toggle = document.getElementById(toggleId);
            if (toggle && !toggle.checked) return;

            const char = e.key;

            if (/[1-5]/.test(char) && menuEl && menuEl.style.display === 'block') {
                e.preventDefault();
                select(parseInt(char) - 1);
                return;
            }

            if (char === " " || char === "Enter") {
                if (currentWord.length > 0) {
                    e.preventDefault();
                    // Fetch latest suggestions if none exist or use first
                    const candidates = currentSuggestions.length > 0 ? currentSuggestions : await KannadaTranslit.getGoogleSuggestions(currentWord);
                    currentSuggestions = candidates;
                    select(0);
                }
            } else if (char.length === 1 && /[a-zA-Z]/.test(char)) {
                currentWord += char;
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(async () => {
                    if (currentWord.length < 1) return;
                    const candidates = await KannadaTranslit.getGoogleSuggestions(currentWord);
                    if (candidates.length === 0) return;

                    let x, y;
                    if (isTiny && editorObj) {
                        try {
                            const rect = editorObj.selection.getRect();
                            const iframe = editorObj.getContentAreaContainer().querySelector('iframe');
                            const iframeRect = iframe.getBoundingClientRect();
                            
                            // Absolute positioning: scroll + iframe offset + cursor within iframe
                            x = (window.scrollX || window.pageXOffset) + iframeRect.left + rect.x;
                            y = (window.scrollY || window.pageYOffset) + iframeRect.top + rect.y + 35;
                        } catch (posErr) {
                            console.warn("IME Position Error:", posErr);
                            return;
                        }
                    } else if (el) {
                        const rect = el.getBoundingClientRect();
                        x = (window.scrollX || window.pageXOffset) + rect.left;
                        y = (window.scrollY || window.pageYOffset) + rect.top + rect.height + 5;
                    } else {
                        return; // Nowhere to show the menu
                    }
                    showMenu(x, y, candidates);
                }, 100);
            } else if (char === "Backspace") {
                if (currentWord.length > 0) {
                    currentWord = currentWord.slice(0, -1);
                }
                if (!currentWord && menuEl) hideMenu();
            } else if (char === "Escape") {
                hideMenu();
            }
        }

        if (isTiny) {
            // TinyMCE 6 uses lowercase event names
            editorObj.on('keydown', handleKey);
        } else {
            el.addEventListener('keydown', handleKey);
        }

        // Global dismissers
        window.addEventListener('mousedown', (e) => {
            if (menuEl && !menuEl.contains(e.target)) hideMenu();
        });
    }

    return {
        init: function(el, toggleId, isTiny = false, editorObj = null) {
            createInstance(el, toggleId, isTiny, editorObj);
        }
    };
})();

function hookKannadaIME(id, toggleId) { VKN_IME.init(document.getElementById(id), toggleId); }
function hookTinyMCE(editor, toggleId) { VKN_IME.init(null, toggleId, true, editor); }
