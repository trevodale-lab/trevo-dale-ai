import './bootstrap';

const chatApp = document.getElementById('chatApp');

if (chatApp) {
    const chatBox = document.getElementById('chatBox');
    const historyList = document.getElementById('historyList');
    const searchInput = document.getElementById('searchHistory');
    const messageInput = document.getElementById('msgInput');
    const chatForm = document.getElementById('chatForm');
    const sendButton = document.getElementById('sendButton');
    const notice = document.getElementById('chatNotice');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    function addMessage(role, text) {
        const row = document.createElement('div');
        row.className = role === 'user'
            ? 'flex justify-end'
            : 'flex items-start gap-3';

        if (role !== 'user') {
            const avatar = document.createElement('span');
            avatar.className = 'flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-600 font-bold text-white';
            avatar.textContent = 'T';
            row.append(avatar);
        }

        const bubble = document.createElement('div');
        bubble.className = role === 'user'
            ? 'max-w-[85%] rounded-2xl rounded-br-md bg-blue-600 px-5 py-3 text-white'
            : role === 'error'
                ? 'max-w-[85%] whitespace-pre-wrap rounded-2xl border border-red-200 bg-red-50 p-5 text-red-700'
                : 'max-w-[85%] whitespace-pre-wrap rounded-2xl border bg-white p-5 leading-relaxed shadow-sm';
        bubble.textContent = text;
        row.append(bubble);
        chatBox.append(row);

        return row;
    }

    function scrollToLatest() {
        chatBox.scrollTop = chatBox.scrollHeight;
    }

    function showConversation(chat) {
        chatBox.replaceChildren();
        addMessage('user', chat.message);
        addMessage('assistant', chat.reply);
        scrollToLatest();
    }

    function filterHistory() {
        const query = searchInput.value.trim().toLowerCase();
        historyList.querySelectorAll('[data-history-item]').forEach((item) => {
            item.classList.toggle('hidden', !item.dataset.search.includes(query));
        });
    }

    async function loadHistory() {
        const response = await fetch(chatApp.dataset.historyUrl, {
            headers: { Accept: 'application/json' },
        });

        if (!response.ok) {
            throw new Error('Could not load your saved conversations.');
        }

        const chats = await response.json();
        historyList.replaceChildren();

        if (!chats.length) {
            const empty = document.createElement('p');
            empty.className = 'p-2 text-xs text-white/50';
            empty.textContent = 'No saved chats yet';
            historyList.append(empty);
            return;
        }

        chats.forEach((chat) => {
            const item = document.createElement('div');
            item.dataset.historyItem = '';
            item.dataset.search = chat.message.toLowerCase();
            item.className = 'group flex items-center gap-1 rounded-lg hover:bg-white/10';

            const openButton = document.createElement('button');
            openButton.type = 'button';
            openButton.className = 'min-w-0 flex-1 truncate p-2.5 text-left text-sm';
            openButton.textContent = chat.message;
            openButton.addEventListener('click', () => showConversation(chat));

            const deleteButton = document.createElement('button');
            deleteButton.type = 'button';
            deleteButton.className = 'px-2 text-xs text-red-300 opacity-0 hover:text-red-200 group-hover:opacity-100';
            deleteButton.textContent = 'Delete';
            deleteButton.setAttribute('aria-label', 'Delete saved conversation');
            deleteButton.addEventListener('click', async () => {
                if (!window.confirm('Delete this conversation?')) {
                    return;
                }

                try {
                    const url = chatApp.dataset.deleteUrl.replace('__ID__', String(chat.id));
                    const deleteResponse = await fetch(url, {
                        method: 'DELETE',
                        headers: {
                            Accept: 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                    });

                    if (!deleteResponse.ok) {
                        throw new Error('Could not delete that conversation.');
                    }

                    await loadHistory();
                } catch {
                    notice.textContent = 'Could not delete that conversation.';
                }
            });

            item.append(openButton, deleteButton);
            historyList.append(item);
        });

        filterHistory();
    }

    async function sendMessage(message) {
        const response = await fetch(chatApp.dataset.chatUrl, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ message }),
        });
        const data = await response.json();

        if (!response.ok) {
            if (response.status === 401) {
                window.location.href = '/login';
                return;
            }

            throw new Error(data.message || 'Your message could not be sent.');
        }

        addMessage('assistant', data.reply);
        scrollToLatest();
        await loadHistory();
    }

    chatForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const message = messageInput.value.trim();
        if (!message || sendButton.disabled) {
            return;
        }

        document.getElementById('welcomeMsg')?.remove();
        addMessage('user', message);
        scrollToLatest();
        messageInput.value = '';
        sendButton.disabled = true;
        messageInput.disabled = true;
        notice.textContent = 'TREVO AI is thinking…';

        try {
            await sendMessage(message);
            notice.textContent = '';
        } catch (error) {
            addMessage('error', error.message);
            notice.textContent = error.message;
        } finally {
            sendButton.disabled = false;
            messageInput.disabled = false;
            messageInput.focus();
        }
    });

    function startNewChat() {
        chatBox.replaceChildren();
        const welcome = document.createElement('div');
        welcome.id = 'welcomeMsg';
        welcome.className = 'flex min-h-full flex-col items-center justify-center text-center';
        const title = document.createElement('h2');
        title.className = 'text-3xl font-extrabold';
        title.textContent = 'How can I help today?';
        welcome.append(title);
        chatBox.append(welcome);
        messageInput.focus();
    }

    document.getElementById('newChatButton').addEventListener('click', startNewChat);
    document.getElementById('mobileNewChatButton').addEventListener('click', startNewChat);
    searchInput.addEventListener('input', filterHistory);
    document.querySelectorAll('[data-prompt]').forEach((button) => {
        button.addEventListener('click', () => {
            messageInput.value = button.dataset.prompt;
            messageInput.focus();
        });
    });

    loadHistory().catch((error) => {
        notice.textContent = error.message;
    });
}
