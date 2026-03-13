<!-- AI Chatbot Widget -->
<div class="chatbot-widget" id="chatbotWidget">
    <div class="chatbot-toggle" id="chatbotToggle">
        <i class="fas fa-robot"></i>
        <i class="fas fa-times"></i>
    </div>
    
    <div class="chatbot-container" id="chatbotContainer">
        <div class="chatbot-header">
            <div class="chatbot-header-info">
                <i class="fas fa-robot"></i>
                <div>
                    <h3>IFA's Assistant</h3>
                    <p>AI-powered help</p>
                </div>
            </div>
            <button class="chatbot-close" id="chatbotClose">
                <i class="fas fa-minus"></i>
            </button>
        </div>
        
        <div class="chatbot-messages" id="chatbotMessages">
            <div class="message bot-message">
                <div class="message-content">
                    Hi! I'm IFA's virtual assistant. How can I help you today?
                </div>
                <span class="message-time">Just now</span>
            </div>
        </div>
        
        <div class="chatbot-input">
            <form id="chatbotForm">
                <input type="text" id="chatbotInput" placeholder="Type your message..." autocomplete="off">
                <button type="submit">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </form>
            <div class="chatbot-suggestions">
                <button class="suggestion-btn">Who are you?</button>
                <button class="suggestion-btn">What projects?</button>
                <button class="suggestion-btn">Contact info</button>
                <button class="suggestion-btn">Skills</button>
            </div>
        </div>
    </div>
</div>