// =========================================================
// 1. DONNÉES INITIALES DU DOMAINE (PARCELLES & ROTATIONS)
// =========================================================
let parcelsData = [
    {
        id: 1,
        name: "Parcelle Nord - Oliviers",
        area: 14.5,
        crop: "Oliviers",
        category: "Arboriculture",
        soil: "Argilo-calcaire",
        moisture: "42%",
        status: "Optimal",
        rotation2026: "Oliviers (En cours)",
        rotation2027: "Oliviers + Couvert végétal",
        rotation2028: "Oliviers + Légumineuses",
        waterSaving: "-18%"
    },
    {
        id: 2,
        name: "Plaine Sud - Blé dur",
        area: 22.0,
        crop: "Blé dur",
        category: "Céréale",
        soil: "Limono-argileux",
        moisture: "28%",
        status: "Stress modéré",
        rotation2026: "Blé dur",
        rotation2027: "Pois chiche (Fixation azote)",
        rotation2028: "Orge résistante",
        waterSaving: "-26%"
    },
    {
        id: 3,
        name: "Coteaux Est - Orge",
        area: 11.2,
        crop: "Orge",
        category: "Céréale",
        soil: "Sablo-limoneux",
        moisture: "34%",
        status: "Bon",
        rotation2026: "Orge",
        rotation2027: "Jachère mellifère",
        rotation2028: "Blé dur",
        waterSaving: "-22%"
    },
    {
        id: 4,
        name: "Vallon Ouest - Repos",
        area: 6.8,
        crop: "Pois chiche",
        category: "Repos",
        soil: "Calcaire drainant",
        moisture: "39%",
        status: "Optimal",
        rotation2026: "Jachère / Pois chiche",
        rotation2027: "Blé dur",
        rotation2028: "Orge",
        waterSaving: "-30%"
    }
];

// =========================================================
// 2. FONCTIONS GLOBALES DES MODALES (appelées par onclick="...")
// =========================================================
window.openModal = function () {
    const modal = document.getElementById('parcelModal');
    if (modal) {
        modal.style.display = 'flex';
        modal.classList.add('active', 'open');
    }
};

window.closeModal = function () {
    const modal = document.getElementById('parcelModal');
    if (modal) {
        modal.style.display = 'none';
        modal.classList.remove('active', 'open');
    }
    const compareModal = document.getElementById('compareScenariosModal');
    if (compareModal) {
        compareModal.style.display = 'none';
    }
};

window.openCompareModal = function (parcelName = "Toutes les parcelles") {
    let modal = document.getElementById('compareScenariosModal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'compareScenariosModal';
        modal.className = 'modal-backdrop';
        document.body.appendChild(modal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) window.closeModal();
        });
    }

    modal.innerHTML = `
        <div class="modal-card" style="max-width: 620px; width: 95%;">
            <h3>Comparaison des scénarios — ${parcelName}</h3>
            <p style="font-size:0.9rem; opacity:0.85; margin-bottom:1rem;">Simulation basée sur les relevés climatiques NASA et le bilan hydrique du sol.</p>
            <table class="data-table" style="width:100%; margin-bottom:1.2rem;">
                <thead>
                    <tr>
                        <th>Indicateur</th>
                        <th>Scénario Classique</th>
                        <th>Scénario FieldShift (Recommandé)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Consommation d'eau</td>
                        <td>4 400 m³/ha</td>
                        <td style="color:#10b981; font-weight:600;">3 320 m³/ha (-24%)</td>
                    </tr>
                    <tr>
                        <td>Azote naturel du sol</td>
                        <td>Déficit (-25 kg/ha)</td>
                        <td style="color:#10b981; font-weight:600;">+42 kg/ha (Légumineuses)</td>
                    </tr>
                    <tr>
                        <td>Résilience sécheresse</td>
                        <td>Faible</td>
                        <td style="color:#10b981; font-weight:600;">Élevée (+19% rendement)</td>
                    </tr>
                </tbody>
            </table>
            <div class="modal-actions">
                <button type="button" class="btn-primary" onclick="closeModal()">Fermer</button>
            </div>
        </div>
    `;
    modal.style.display = 'flex';
};

// =========================================================
// 3. RENDU DES PARCELLES ET DU TABLEAU DES ROTATIONS
// =========================================================
function renderParcels(filter = 'all') {
    const container = document.getElementById('parcelsCardsContainer');
    if (!container) return;

    const filtered = filter === 'all'
        ? parcelsData
        : parcelsData.filter(p => p.category.toLowerCase() === filter.toLowerCase());

    container.innerHTML = filtered.map(p => `
        <div class="card parcel-card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.5rem;">
                <h3 style="margin:0;">${p.name}</h3>
                <span class="badge">${p.status}</span>
            </div>
            <p style="margin:0.25rem 0;"><strong>Surface :</strong> ${p.area} ha</p>
            <p style="margin:0.25rem 0;"><strong>Culture :</strong> ${p.crop} (${p.category})</p>
            <p style="margin:0.25rem 0;"><strong>Humidité sol :</strong> ${p.moisture} • <strong>Sol :</strong> ${p.soil}</p>
        </div>
    `).join('');
}

function renderRotations() {
    const tbody = document.getElementById('rotationsTableBody');
    if (!tbody) return;

    tbody.innerHTML = parcelsData.map(p => `
        <tr>
            <td><strong>${p.name}</strong><br><small>${p.area} ha</small></td>
            <td>${p.soil}</td>
            <td>${p.rotation2026}</td>
            <td><strong>${p.rotation2027}</strong></td>
            <td>${p.rotation2028}</td>
            <td><span style="color:#10b981; font-weight:600;">${p.waterSaving}</span></td>
            <td>
                <button type="button" class="btn-secondary" onclick="openCompareModal('${p.name.replace(/'/g, "\\'")}')">
                    Comparer les scénarios
                </button>
            </td>
        </tr>
    `).join('');
}

// =========================================================
// 4. FORMATAGE MARKDOWN SÉCURISÉ POUR LES RÉPONSES DU BOT
// =========================================================
function formatBotMarkdown(rawText) {
    if (!rawText) return '';

    let html = rawText
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');

    html = html.replace(/^###\s+(.+)$/gm, '<strong style="display:block;font-size:1rem;margin:8px 0 4px 0;color:#0f172a;">$1</strong>');
    html = html.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
    html = html.replace(/\*(.+?)\*/g, '<em>$1</em>');
    html = html.replace(/`([^`]+)`/g, '<code style="background:rgba(15,23,42,0.08);padding:1px 5px;border-radius:4px;font-size:0.86rem;">$1</code>');
    html = html.replace(/^\s*[-*]\s+(.+)$/gm, '<div style="display:flex;gap:6px;margin:3px 0;"><span style="color:#10b981;font-weight:bold;">•</span><span>$1</span></div>');
    html = html.replace(/^\s*(\d+\.)\s+(.+)$/gm, '<div style="display:flex;gap:6px;margin:3px 0;"><strong style="color:#1b4332;">$1</strong><span>$2</span></div>');
    html = html.replace(/\n/g, '<br>');

    return html;
}

// =========================================================
// 5. INITIALISATION AU CHARGEMENT DE LA PAGE
// =========================================================
document.addEventListener('DOMContentLoaded', function () {
    console.log('✅ FieldShift initialisé avec succès - app.js:207');

    // Affiche immédiatement les parcelles et les rotations
    renderParcels('all');
    renderRotations();

    // Filtres de parcelles
    document.querySelectorAll('#parcelFilters .filter-pill').forEach(pill => {
        pill.addEventListener('click', function () {
            document.querySelectorAll('#parcelFilters .filter-pill').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            renderParcels(this.getAttribute('data-filter') || 'all');
        });
    });

    // Tout bouton "Comparer les scénarios" supplémentaire dans le HTML
    document.querySelectorAll('button, a').forEach(btn => {
        if (btn.textContent.trim().toLowerCase().includes('comparer les scénarios') && !btn.getAttribute('onclick')) {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                window.openCompareModal();
            });
        }
    });

    // Fermeture de #parcelModal au clic sur l'arrière-plan
    const parcelModal = document.getElementById('parcelModal');
    if (parcelModal) {
        parcelModal.addEventListener('click', function (e) {
            if (e.target === parcelModal) {
                window.closeModal();
            }
        });
    }

    // Soumission du formulaire d'ajout de parcelle (#addParcelForm)
    const addParcelForm = document.getElementById('addParcelForm');
    if (addParcelForm) {
        addParcelForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const name = document.getElementById('newParcelName').value.trim();
            const area = parseFloat(document.getElementById('newParcelArea').value);
            const crop = document.getElementById('newParcelCrop').value;

            if (!name || isNaN(area)) return;

            const categoryMap = {
                'Blé dur': 'Céréale',
                'Orge': 'Céréale',
                'Oliviers': 'Arboriculture',
                'Pois chiche': 'Repos'
            };

            parcelsData.push({
                id: Date.now(),
                name: name,
                area: area,
                crop: crop,
                category: categoryMap[crop] || 'Céréale',
                soil: 'Argilo-limoneux',
                moisture: '36%',
                status: 'Optimal',
                rotation2026: crop,
                rotation2027: crop === 'Pois chiche' ? 'Blé dur' : 'Pois chiche (Rotation)',
                rotation2028: 'Orge',
                waterSaving: '-21%'
            });

            renderParcels('all');
            renderRotations();
            addParcelForm.reset();
            window.closeModal();
        });
    }

    // =========================================================
    // 6. CHATBOT IA CONNECTÉ À /chat + SUGGESTIONS RAPIDES
    // =========================================================
    const chatInput = document.querySelector('#chat-input, #user-input, .chat-input, aside input[type="text"], aside textarea, .chatbot input, .assistant input, input[placeholder*="question" i], input[placeholder*="message" i], input[placeholder*="demande" i]');
    const chatForm = chatInput ? chatInput.closest('form') : null;
    const sendBtn = chatForm
        ? chatForm.querySelector('button[type="submit"], button')
        : (chatInput?.parentElement?.querySelector('button') || document.querySelector('#send-btn, .send-btn'));

    let chatMessages = document.querySelector('#chat-messages, .chat-messages, .chat-body, .messages-container');
    if (!chatMessages && chatInput) {
        const chatContainer = chatInput.closest('aside, section, .chat-panel, .chatbot, .assistant, div[class*="chat" i]');
        if (chatContainer) {
            const candidates = Array.from(chatContainer.querySelectorAll('div')).filter(div =>
                !div.contains(chatInput) && div.children.length > 0
            );
            chatMessages = candidates[0] || chatContainer;
        }
    }

    // Ajout automatique de 3 boutons de questions rapides au-dessus de la zone de saisie
    if (chatInput && !document.getElementById('fs-quick-prompts')) {
        const inputAnchor = chatForm || chatInput.parentElement;
        if (inputAnchor && inputAnchor.parentElement) {
            const quickBar = document.createElement('div');
            quickBar.id = 'fs-quick-prompts';
            quickBar.style.cssText = 'display:flex;flex-wrap:wrap;gap:6px;margin-bottom:8px;';

            const presets = [
                { label: '💧 Risque hydrique', prompt: 'Analyse le risque hydrique actuel selon les données météo NASA.' },
                { label: '🌾 Rotation 2027', prompt: 'Quelle rotation recommandes-tu après le blé dur pour économiser l’eau ?' },
                { label: '📊 Résumé météo', prompt: 'Fais-moi un résumé court des indicateurs clés du fichier météo NASA.' }
            ];

            presets.forEach(item => {
                const chip = document.createElement('button');
                chip.type = 'button';
                chip.textContent = item.label;
                chip.style.cssText = 'font-size:0.78rem;padding:4px 9px;border-radius:999px;border:1px solid #cbd5e1;background:#f8fafc;color:#1e293b;cursor:pointer;';
                chip.addEventListener('click', () => handleSendMessage(item.prompt));
                quickBar.appendChild(chip);
            });

            inputAnchor.parentElement.insertBefore(quickBar, inputAnchor);
        }
    }

    function appendMessage(sender, text, messageId = null) {
        if (!chatMessages) {
            alert(sender + ' : ' + text);
            return null;
        }

        const msgWrapper = document.createElement('div');
        if (messageId) msgWrapper.id = messageId;

        msgWrapper.style.marginBottom = '10px';
        msgWrapper.style.padding = '10px 14px';
        msgWrapper.style.borderRadius = '12px';
        msgWrapper.style.maxWidth = '85%';
        msgWrapper.style.lineHeight = '1.5';
        msgWrapper.style.fontSize = '0.92rem';
        msgWrapper.style.wordBreak = 'break-word';

        if (sender === 'user') {
            msgWrapper.style.backgroundColor = '#1b4332';
            msgWrapper.style.color = '#ffffff';
            msgWrapper.style.marginLeft = 'auto';
            msgWrapper.style.whiteSpace = 'pre-wrap';
            msgWrapper.textContent = text;
        } else {
            msgWrapper.style.backgroundColor = '#f1f5f9';
            msgWrapper.style.color = '#1e293b';
            msgWrapper.style.marginRight = 'auto';
            msgWrapper.innerHTML = formatBotMarkdown(text);
        }

        chatMessages.appendChild(msgWrapper);
        chatMessages.scrollTop = chatMessages.scrollHeight;
        return msgWrapper;
    }

    async function handleSendMessage(customText = null) {
        if (!chatInput && !customText) return;

        const userText = (customText !== null ? customText : chatInput.value).trim();
        if (!userText) return;

        appendMessage('user', userText);
        if (customText === null && chatInput) chatInput.value = '';

        const loadingId = 'bot-loading-' + Date.now();
        const loadingBubble = appendMessage('bot', 'Analyse des données météo NASA en cours...', loadingId);

        if (sendBtn) sendBtn.disabled = true;

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (!csrfToken) {
                throw new Error('Ajoutez <meta name="csrf-token" content="{{ csrf_token() }}"> dans le <head> de dashboard.blade.php.');
            }

            const response = await fetch('/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ message: userText })
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.reply || data.message || `Erreur serveur (${response.status})`);
            }

            if (loadingBubble) {
                loadingBubble.innerHTML = formatBotMarkdown(data.reply || 'Aucune réponse reçue.');
            }
        } catch (error) {
            console.error('Erreur FieldShift: - app.js:404', error);
            if (loadingBubble) {
                loadingBubble.style.backgroundColor = '#fee2e2';
                loadingBubble.style.color = '#991b1b';
                loadingBubble.textContent = 'Erreur : ' + error.message;
            }
        } finally {
            if (sendBtn) sendBtn.disabled = false;
            if (chatMessages) chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    }

    if (chatForm) {
        chatForm.addEventListener('submit', function (e) {
            e.preventDefault();
            handleSendMessage();
        });
    }
    if (sendBtn) {
        sendBtn.addEventListener('click', function (e) {
            e.preventDefault();
            handleSendMessage();
        });
    }
    if (chatInput) {
        chatInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                handleSendMessage();
            }
        });
    }

    // =========================================================
    // 7. NAVIGATION DU MENU LATÉRAL (.app-view)
    // =========================================================
    const navLinks = document.querySelectorAll('nav a, aside a, .sidebar a, [data-target], [data-section], [data-tab]');
    navLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            const rawTarget = this.getAttribute('data-target')
                || this.getAttribute('data-section')
                || this.getAttribute('data-tab')
                || this.getAttribute('href');

            if (!rawTarget || rawTarget === '#' || rawTarget.startsWith('http')) return;

            const cleanId = rawTarget.replace(/^#/, '');
            const targetSection = document.getElementById(cleanId);

            if (targetSection) {
                e.preventDefault();
                navLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');

                const siblings = Array.from(targetSection.parentElement.children).filter(el => el.id);
                siblings.forEach(sec => sec.style.display = 'none');
                targetSection.style.display = 'block';
            }
        });
    });
});