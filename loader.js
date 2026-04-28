(function () {
    const script = document.currentScript;
    const apiKey = script.getAttribute("data-api-key");

    if (!apiKey) {
        console.error("Chat Widget: API KEY missing");
        return;
    }

    // Get current domain
    const currentScriptSrc = script.src;
    const widgetPath = currentScriptSrc.substring(0, currentScriptSrc.lastIndexOf('/')) + '/widget.html';
    
    const iframe = document.createElement("iframe");
    iframe.src = widgetPath + "?key=" + encodeURIComponent(apiKey);
    
    iframe.style.position = "fixed";
    iframe.style.bottom = "0";
    iframe.style.right = "0";
    iframe.style.width = "100%";
    iframe.style.height = "100%";
    iframe.style.border = "none";
    iframe.style.zIndex = "999999";
    iframe.style.display = "none"; // Initially hidden

    document.body.appendChild(iframe);

    // Create chat button
    const chatButton = document.createElement("div");
    chatButton.innerHTML = `
        <style>
            .chat-widget-button {
                position: fixed;
                bottom: 20px;
                right: 20px;
                width: 60px;
                height: 60px;
                background: #25D366;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 1000000;
                transition: all 0.3s ease;
            }
            .chat-widget-button:hover {
                transform: scale(1.1);
                box-shadow: 0 6px 20px rgba(0,0,0,0.2);
            }
            .chat-widget-button img {
                width: 55px;
                height: 55px;
            }
        </style>
        <div class="chat-widget-button">
            <img src="whatsapp.png" alt="Chat">
        </div>
    `;

    document.body.appendChild(chatButton);

    // Toggle chat
    chatButton.querySelector('.chat-widget-button').addEventListener('click', function() {
        if (iframe.style.display === 'none') {
            iframe.style.display = 'block';
        } else {
            iframe.style.display = 'none';
        }
    });

    // Auto-open after delay
    setTimeout(() => {
        iframe.style.display = 'block';
    }, 2500);

    console.log("Chat Widget loaded successfully");
})();