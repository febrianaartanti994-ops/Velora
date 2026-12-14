document.addEventListener("DOMContentLoaded", () => {
    const mobileMenuBtn = document.getElementById("mobile-menu-btn");
    const mobileMenu = document.getElementById("mobile-menu");
    mobileMenuBtn?.addEventListener("click", () => {
        mobileMenu?.classList.toggle("hidden");
    });
    const chatForm = document.getElementById("chat-form");
    if (!chatForm) return;

    const chatInput = document.getElementById("chat-input");
    const chatMessages = document.getElementById("chat-messages");
    const sendBtn = document.getElementById("send-btn");
    const clearChatBtn = document.getElementById("clear-chat");
    const endpointUrl = chatForm.dataset.endpoint;
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute("content");

    function formatText(text) {
        return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/\*\*(.*?)\*\*/g, "<strong>$1</strong>")
            .replace(/\n/g, "<br>");
    }

    function appendUserMessage(text) {
        const wrapper = document.createElement("div");
        wrapper.className = "flex justify-end";
        wrapper.innerHTML = `
            <div class="bg-velora-200 text-white px-4 py-3 rounded-2xl rounded-tr-none max-w-[85%] sm:max-w-xl text-sm leading-relaxed shadow-xs break-words">
                ${formatText(text)}
            </div>
        `;
        chatMessages.appendChild(wrapper);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function appendAiMessage(text, isError = false) {
        const wrapper = document.createElement("div");
        wrapper.className =
            "flex items-start space-x-2.5 sm:space-x-3 max-w-[90%] sm:max-w-2xl";
        const bubbleColor = isError
            ? "bg-red-100 text-red-700 border border-red-200"
            : "bg-velora-100 text-gray-800";

        wrapper.innerHTML = `
            <div class="w-8 h-8 rounded-full bg-velora-200 text-white flex items-center justify-center text-sm font-bold shrink-0">
                V
            </div>
            <div class="${bubbleColor} px-4 py-3 rounded-2xl rounded-tl-none text-sm leading-relaxed shadow-xs break-words">
                ${formatText(text)}
            </div>
        `;
        chatMessages.appendChild(wrapper);
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function appendLoading() {
        const id = "loading-" + Date.now();
        const wrapper = document.createElement("div");
        wrapper.id = id;
        wrapper.className =
            "flex items-start space-x-2.5 sm:space-x-3 max-w-2xl";
        wrapper.innerHTML = `
            <div class="w-8 h-8 rounded-full bg-velora-200 text-white flex items-center justify-center text-sm font-bold shrink-0">
                V
            </div>
            <div class="bg-velora-100 text-gray-600 px-4 py-3.5 rounded-2xl rounded-tl-none text-sm flex items-center space-x-1.5 shadow-xs">
                <span class="w-2 h-2 bg-velora-200 rounded-full animate-bounce [animation-delay:-0.3s]"></span>
                <span class="w-2 h-2 bg-velora-200 rounded-full animate-bounce [animation-delay:-0.15s]"></span>
                <span class="w-2 h-2 bg-velora-200 rounded-full animate-bounce"></span>
            </div>
        `;
        chatMessages.appendChild(wrapper);
        chatMessages.scrollTop = chatMessages.scrollHeight;
        return id;
    }

    async function sendMessageText(message) {
        if (!message) return;

        appendUserMessage(message);
        chatInput.value = "";
        chatInput.disabled = true;
        sendBtn.disabled = true;

        const loadingId = appendLoading();

        try {
            const response = await fetch(endpointUrl, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                },
                body: JSON.stringify({ message }),
            });

            const data = await response.json();
            document.getElementById(loadingId)?.remove();

            if (response.ok && data.status === "success") {
                appendAiMessage(data.reply);
            } else {
                appendAiMessage(
                    data.message || "Gagal mendapatkan balasan dari AI.",
                    true,
                );
            }
        } catch (error) {
            document.getElementById(loadingId)?.remove();
            appendAiMessage(
                "Terjadi kesalahan jaringan saat menghubungi server.",
                true,
            );
        } finally {
            chatInput.disabled = false;
            sendBtn.disabled = false;
            chatInput.focus();
        }
    }

    chatForm.addEventListener("submit", (e) => {
        e.preventDefault();
        sendMessageText(chatInput.value.trim());
    });

    clearChatBtn?.addEventListener("click", () => {
        chatMessages.innerHTML = "";
        appendAiMessage(
            `Halo, ${chatMessages.dataset.greeting}. Ada yang bisa saya bantu terkait kebun Anda?`,
        );
    });
});
