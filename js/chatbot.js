/**
 * AI Chatbot Widget
 * IFA Sanbato Portfolio
 */

document.addEventListener('DOMContentLoaded', function() {
    const chatbotWidget = document.getElementById('chatbotWidget');
    const chatbotToggle = document.getElementById('chatbotToggle');
    const chatbotContainer = document.getElementById('chatbotContainer');
    const chatbotClose = document.getElementById('chatbotClose');
    const chatbotForm = document.getElementById('chatbotForm');
    const chatbotInput = document.getElementById('chatbotInput');
    const chatbotMessages = document.getElementById('chatbotMessages');
    const suggestionBtns = document.querySelectorAll('.suggestion-btn');
    
    // Bot responses database
    const botResponses = {
        greeting: [
            "Hello! How can I assist you today?",
            "Hi there! What would you like to know about IFA?",
            "Welcome! I'm here to help you learn more about IFA's work."
        ],
        
        who: [
            "I'm the AI assistant for IFA Sanbato's portfolio. I can tell you about his projects, skills, and experience!",
            "I'm your virtual guide to IFA Sanbato's portfolio. Ask me anything about his work!"
        ],
        
        projects: [
            "IFA has worked on several projects including an E-Commerce platform, Task Management app, Weather Dashboard, and a Blog CMS. Would you like details about any specific project?",
            "You can check out his projects in the Projects section! He has full-stack, frontend, and backend projects. Which category interests you?"
        ],
        
        skills: [
            "IFA is skilled in HTML5, CSS3, JavaScript, PHP, Python, and various tools like Git, MySQL, and VS Code. He's also learning new technologies every day!",
            "His technical skills include frontend (HTML, CSS, JS), backend (PHP, Python), and database management (MySQL). He's a versatile full-stack developer!"
        ],
        
        contact: [
            "You can reach IFA through the contact form on this website, or connect with him on GitHub, LinkedIn, and Telegram. All links are in the footer!",
            "Want to get in touch? Head over to the Contact page and send a message. He typically responds within 24-48 hours."
        ],
        
        education: [
            "IFA is currently pursuing a B.Sc. in Software Engineering in Ethiopia. He's in his third year and passionate about web development.",
            "He's a Software Engineering student with a focus on full-stack development. He combines academic knowledge with practical project experience."
        ],
        
        location: [
            "IFA is based in Addis Ababa, Ethiopia. He's proud of his Ethiopian heritage and contributes to the local tech community.",
            "He's located in Ethiopia and is open to remote opportunities worldwide!"
        ],
        
        experience: [
            "IFA has 3+ years of learning experience in software development. He's built over 15 projects and continues to expand his skill set.",
            "His journey started 3 years ago with HTML and CSS, and he's now proficient in full-stack development with PHP and JavaScript."
        ],
        
        default: [
            "I'm not sure I understand. Could you rephrase that? You can ask me about IFA's projects, skills, experience, or how to contact him.",
            "Hmm, I don't have information about that. Try asking about his projects, skills, or background!"
        ],
        
        thanks: [
            "You're welcome! Is there anything else you'd like to know?",
            "Happy to help! Let me know if you need anything else.",
            "My pleasure! Feel free to ask more questions."
        ]
    };
    
    // Toggle chatbot
    if(chatbotToggle) {
        chatbotToggle.addEventListener('click', function() {
            this.classList.toggle('active');
            chatbotContainer.classList.toggle('active');
            
            if(chatbotContainer.classList.contains('active')) {
                chatbotInput.focus();
            }
        });
    }
    
    // Close chatbot
    if(chatbotClose) {
        chatbotClose.addEventListener('click', function() {
            chatbotToggle.classList.remove('active');
            chatbotContainer.classList.remove('active');
        });
    }
    
    // Handle form submission
    if(chatbotForm) {
        chatbotForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const userMessage = chatbotInput.value.trim();
            
            if(userMessage === '') return;
            
            // Add user message
            addMessage(userMessage, 'user');
            
            // Clear input
            chatbotInput.value = '';
            
            // Process and respond
            setTimeout(() => {
                const botResponse = generateResponse(userMessage);
                addMessage(botResponse, 'bot');
            }, 500);
        });
    }
    
    // Handle suggestion buttons
    suggestionBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const message = this.textContent;
            addMessage(message, 'user');
            
            setTimeout(() => {
                const botResponse = generateResponse(message);
                addMessage(botResponse, 'bot');
            }, 500);
        });
    });
    
    // Add message to chat
    function addMessage(text, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${sender}-message`;
        
        const contentDiv = document.createElement('div');
        contentDiv.className = 'message-content';
        contentDiv.textContent = text;
        
        const timeSpan = document.createElement('span');
        timeSpan.className = 'message-time';
        timeSpan.textContent = getCurrentTime();
        
        messageDiv.appendChild(contentDiv);
        messageDiv.appendChild(timeSpan);
        
        chatbotMessages.appendChild(messageDiv);
        
        // Scroll to bottom
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }
    
    // Generate bot response
    function generateResponse(message) {
        message = message.toLowerCase();
        
        // Check for greetings
        if(message.match(/hello|hi|hey|greetings|good morning|good afternoon|good evening/i)) {
            return getRandomResponse('greeting');
        }
        
        // Check for thanks
        if(message.match(/thank|thanks|appreciate|grateful/i)) {
            return getRandomResponse('thanks');
        }
        
        // Check for who/what are you
        if(message.match(/who are you|what are you|your name|你是谁/i)) {
            return getRandomResponse('who');
        }
        
        // Check for projects
        if(message.match(/project|work|portfolio|showcase|what have you built|applications|apps/i)) {
            return getRandomResponse('projects');
        }
        
        // Check for skills
        if(message.match(/skill|technologies|tech stack|what can you do|proficient|擅长/i)) {
            return getRandomResponse('skills');
        }
        
        // Check for contact
        if(message.match(/contact|reach|email|message|get in touch|hire/i)) {
            return getRandomResponse('contact');
        }
        
        // Check for education
        if(message.match(/education|study|university|college|degree|student|academic|学习/i)) {
            return getRandomResponse('education');
        }
        
        // Check for location
        if(message.match(/location|where|ethiopia|addis|based|live|country|来自/i)) {
            return getRandomResponse('location');
        }
        
        // Check for experience
        if(message.match(/experience|years|background|history|journey|经历/i)) {
            return getRandomResponse('experience');
        }
        
        // Default response
        return getRandomResponse('default');
    }
    
    // Get random response from category
    function getRandomResponse(category) {
        const responses = botResponses[category] || botResponses.default;
        return responses[Math.floor(Math.random() * responses.length)];
    }
    
    // Get current time
    function getCurrentTime() {
        const now = new Date();
        let hours = now.getHours();
        let minutes = now.getMinutes();
        const ampm = hours >= 12 ? 'PM' : 'AM';
        
        hours = hours % 12;
        hours = hours ? hours : 12; // 0 -> 12
        minutes = minutes < 10 ? '0' + minutes : minutes;
        
        return `${hours}:${minutes} ${ampm}`;
    }
    
    // Add initial bot message after a delay
    setTimeout(() => {
        if(chatbotMessages.children.length === 1) {
            addMessage("Hi! I'm IFA's virtual assistant. How can I help you today?", 'bot');
        }
    }, 1000);
});

// Make chatbot available globally
window.Chatbot = {
    open: function() {
        const toggle = document.getElementById('chatbotToggle');
        const container = document.getElementById('chatbotContainer');
        if(toggle && container) {
            toggle.classList.add('active');
            container.classList.add('active');
        }
    },
    
    close: function() {
        const toggle = document.getElementById('chatbotToggle');
        const container = document.getElementById('chatbotContainer');
        if(toggle && container) {
            toggle.classList.remove('active');
            container.classList.remove('active');
        }
    },
    
    toggle: function() {
        const toggle = document.getElementById('chatbotToggle');
        const container = document.getElementById('chatbotContainer');
        if(toggle && container) {
            toggle.classList.toggle('active');
            container.classList.toggle('active');
        }
    }
};
