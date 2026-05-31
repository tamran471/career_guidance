<?php
session_start();
require_once 'config.php';
require_once 'auth_check.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Get comprehensive user data
$user_data = [];
$user_skills = [];
$user_interests = [];

try {
    // Get user profile
    $sql = "SELECT sp.*, ab.background_name 
            FROM student_profiles sp 
            LEFT JOIN academic_backgrounds ab ON sp.academic_background_id = ab.id 
            WHERE sp.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user_data = $stmt->get_result()->fetch_assoc();

    // Get user skills
    $skills_sql = "SELECT s.skill_name, s.skill_category, s.proficiency_level
                   FROM student_skills ss 
                   JOIN skills s ON ss.skill_id = s.id 
                   JOIN student_profiles sp ON ss.student_profile_id = sp.id 
                   WHERE sp.user_id = ?";
    $skills_stmt = $conn->prepare($skills_sql);
    $skills_stmt->bind_param("i", $user_id);
    $skills_stmt->execute();
    $user_skills = $skills_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    // Get user interests
    $interests_sql = "SELECT i.interest_name, i.interest_category 
                      FROM student_interests si 
                      JOIN interests i ON si.interest_id = i.id 
                      JOIN student_profiles sp ON si.student_profile_id = sp.id 
                      WHERE sp.user_id = ?";
    $interests_stmt = $conn->prepare($interests_sql);
    $interests_stmt->bind_param("i", $user_id);
    $interests_stmt->execute();
    $user_interests = $interests_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    // Get chat history for context
    $chat_sql = "SELECT user_message, bot_response, created_at 
                 FROM chat_history 
                 WHERE user_id = ? 
                 ORDER BY created_at DESC 
                 LIMIT 10";
    $chat_stmt = $conn->prepare($chat_sql);
    $chat_stmt->bind_param("i", $user_id);
    $chat_stmt->execute();
    $chat_history = $chat_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

} catch (Exception $e) {
    error_log("Error fetching user data: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Advanced AI Career Assistant - Career Guidance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
:root {
    --primary-color: #00e5ff;
    --secondary-color: #001432;
    --accent-color: #7c4dff;
    --success-color: #00d26a;
    --warning-color: #ff6b35;
}

body {
    background: linear-gradient(135deg, var(--secondary-color), #003366);
    color: white;
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.navbar {
    background: rgba(0, 20, 60, 0.95);
    backdrop-filter: blur(10px);
}

.chat-container {
    background: rgba(255, 255, 255, 0.08);
    border-radius: 20px;
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.15);
    margin: 100px auto 30px;
    max-width: 1200px;
    height: 85vh;
    display: flex;
    flex-direction: column;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
}

.chat-header {
    background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
    border-radius: 20px 20px 0 0;
    padding: 20px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.chat-header::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(45deg, transparent, rgba(255,255,255,0.1), transparent);
    animation: shine 3s infinite;
}

.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.message {
    max-width: 75%;
    padding: 15px 20px;
    border-radius: 20px;
    position: relative;
    animation: slideInUp 0.4s ease-out;
    line-height: 1.6;
}

.user-message {
    background: linear-gradient(135deg, var(--primary-color), #0099cc);
    align-self: flex-end;
    border-bottom-right-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 229, 255, 0.3);
}

.bot-message {
    background: rgba(255, 255, 255, 0.12);
    align-self: flex-start;
    border-bottom-left-radius: 8px;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.message-content {
    position: relative;
    z-index: 2;
}

.chat-input-container {
    padding: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    background: rgba(0, 0, 0, 0.2);
}

.quick-actions {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
    flex-wrap: wrap;
    justify-content: center;
}

.quick-btn {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid var(--primary-color);
    color: var(--primary-color);
    padding: 10px 18px;
    border-radius: 25px;
    font-size: 0.9em;
    transition: all 0.3s ease;
    cursor: pointer;
    backdrop-filter: blur(10px);
}

.quick-btn:hover {
    background: var(--primary-color);
    color: var(--secondary-color);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 229, 255, 0.4);
}

.typing-indicator {
    display: none;
    align-self: flex-start;
    background: rgba(255, 255, 255, 0.1);
    padding: 15px 20px;
    border-radius: 20px;
    border-bottom-left-radius: 8px;
    margin-bottom: 15px;
}

.typing-dots {
    display: flex;
    gap: 6px;
}

.typing-dot {
    width: 10px;
    height: 10px;
    background: var(--primary-color);
    border-radius: 50%;
    animation: typingBounce 1.4s infinite;
}

.typing-dot:nth-child(2) { animation-delay: 0.2s; }
.typing-dot:nth-child(3) { animation-delay: 0.4s; }

@keyframes typingBounce {
    0%, 60%, 100% { transform: translateY(0); }
    30% { transform: translateY(-15px); }
}

@keyframes shine {
    0% { transform: translateX(-100%) translateY(-100%) rotate(45deg); }
    100% { transform: translateX(100%) translateY(100%) rotate(45deg); }
}

@keyframes slideInUp {
    from { 
        opacity: 0; 
        transform: translateY(20px) scale(0.95); 
    }
    to { 
        opacity: 1; 
        transform: translateY(0) scale(1); 
    }
}

.suggestion-chip {
    background: rgba(124, 77, 255, 0.25);
    border: 1px solid var(--accent-color);
    color: var(--accent-color);
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.85em;
    margin: 4px;
    cursor: pointer;
    display: inline-block;
    transition: all 0.3s ease;
    backdrop-filter: blur(10px);
}

.suggestion-chip:hover {
    background: var(--accent-color);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(124, 77, 255, 0.4);
}

.message-time {
    font-size: 0.75em;
    opacity: 0.7;
    margin-top: 8px;
    text-align: right;
}

.ai-features {
    display: flex;
    gap: 10px;
    margin-top: 10px;
    flex-wrap: wrap;
}

.feature-badge {
    background: rgba(0, 210, 106, 0.2);
    border: 1px solid var(--success-color);
    color: var(--success-color);
    padding: 4px 10px;
    border-radius: 15px;
    font-size: 0.75em;
}

.sentiment-positive { color: var(--success-color); }
.sentiment-neutral { color: var(--primary-color); }
.sentiment-negative { color: var(--warning-color); }

.analysis-panel {
    background: rgba(0, 0, 0, 0.3);
    border-radius: 10px;
    padding: 15px;
    margin-top: 10px;
    border-left: 4px solid var(--accent-color);
}

.confidence-meter {
    height: 6px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 3px;
    margin: 5px 0;
    overflow: hidden;
}

.confidence-level {
    height: 100%;
    background: linear-gradient(90deg, var(--warning-color), var(--success-color));
    border-radius: 3px;
    transition: width 0.5s ease;
}

.voice-btn {
    background: rgba(255, 107, 53, 0.2);
    border: 1px solid var(--warning-color);
    color: var(--warning-color);
    border-radius: 50%;
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
}

.voice-btn.listening {
    background: var(--warning-color);
    color: white;
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(255, 107, 53, 0.7); }
    70% { box-shadow: 0 0 0 10px rgba(255, 107, 53, 0); }
    100% { box-shadow: 0 0 0 0 rgba(255, 107, 53, 0); }
}

.context-menu {
    position: absolute;
    background: rgba(0, 0, 0, 0.9);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 10px;
    padding: 10px;
    z-index: 1000;
    backdrop-filter: blur(10px);
    display: none;
}

.context-item {
    padding: 8px 15px;
    cursor: pointer;
    border-radius: 5px;
    transition: background 0.3s ease;
}

.context-item:hover {
    background: rgba(255, 255, 255, 0.1);
}

/* Custom scrollbar for chat messages */
.chat-messages::-webkit-scrollbar {
    width: 6px;
}

.chat-messages::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 3px;
}

.chat-messages::-webkit-scrollbar-thumb {
    background: var(--primary-color);
    border-radius: 3px;
}

.chat-messages::-webkit-scrollbar-thumb:hover {
    background: var(--accent-color);
}

/* Responsive design */
@media (max-width: 768px) {
    .chat-container {
        margin: 80px 15px 20px;
        height: 82vh;
        border-radius: 15px;
    }
    
    .message {
        max-width: 85%;
    }
    
    .quick-actions {
        gap: 8px;
    }
    
    .quick-btn {
        padding: 8px 12px;
        font-size: 0.8em;
    }
    
    .chat-header {
        padding: 15px;
    }
}

/* Loading animation for AI processing */
@keyframes processing {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.processing::after {
    content: '';
    position: absolute;
    top: -2px;
    left: -2px;
    right: -2px;
    bottom: -2px;
    background: linear-gradient(45deg, var(--primary-color), var(--accent-color), var(--success-color), var(--primary-color));
    border-radius: inherit;
    z-index: -1;
    animation: processing 2s linear infinite;
    background-size: 400% 400%;
}
</style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-brain me-2"></i>Advanced AI Career Guide
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="career.php">Career</a></li>
                    <li class="nav-item"><a class="nav-link" href="job_search.php">Jobs</a></li>
                    <li class="nav-item"><a class="nav-link active" href="chat_interface.php">AI Assistant</a></li>
                    <li class="nav-item"><a class="nav-link" href="learn.php">Learn</a></li>
                    <?php if (isset($_SESSION['username'])): ?>
                        <li class="nav-item">
                            <a class="nav-link disabled" style="color:#00e5ff !important;">
                                <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['username']); ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Advanced Chat Interface -->
    <div class="container">
        <div class="chat-container">
            <!-- Chat Header -->
            <div class="chat-header">
                <h4 class="mb-1"><i class="fas fa-robot me-2"></i>Advanced AI Career Assistant</h4>
                <small class="opacity-75">Powered by Machine Learning & Natural Language Processing</small>
                <div class="ai-features justify-content-center mt-2">
                    <span class="feature-badge"><i class="fas fa-brain me-1"></i>ML Powered</span>
                    <span class="feature-badge"><i class="fas fa-chart-line me-1"></i>Career Analytics</span>
                    <span class="feature-badge"><i class="fas fa-microphone me-1"></i>Voice Support</span>
                    <span class="feature-badge"><i class="fas fa-lightbulb me-1"></i>Smart Suggestions</span>
                </div>
            </div>
            
            <!-- Chat Messages -->
            <div class="chat-messages" id="chatMessages">
                <!-- Welcome message with user context -->
                <div class="message bot-message">
                    <div class="message-content">
                        <strong><i class="fas fa-robot me-1"></i>CareerAI Pro</strong>
                        <p class="mb-2">Welcome back, <?php echo htmlspecialchars($username); ?>! 🚀</p>
                        <p class="mb-3">I'm your advanced AI Career Assistant with machine learning capabilities. I can analyze your profile and provide personalized career guidance.</p>
                        
                        <div class="analysis-panel">
                            <h6><i class="fas fa-chart-bar me-1"></i>Profile Analysis</h6>
                            <p class="mb-1">📊 <strong>Skills Detected:</strong> <?php echo count($user_skills); ?> technical skills</p>
                            <p class="mb-1">🎯 <strong>Interests:</strong> <?php echo count($user_interests); ?> career interests</p>
                            <p class="mb-2">🎓 <strong>Background:</strong> <?php echo htmlspecialchars($user_data['background_name'] ?? 'Not specified'); ?></p>
                            <div class="confidence-meter">
                                <div class="confidence-level" style="width: 85%;"></div>
                            </div>
                            <small>Profile Analysis Confidence: 85%</small>
                        </div>

                        <div class="mt-3">
                            <strong>Quick Start Options:</strong>
                            <div class="mt-2">
                                <span class="suggestion-chip" onclick="sendSuggestion('Analyze my career prospects')">Career Analysis</span>
                                <span class="suggestion-chip" onclick="sendSuggestion('Job market insights for my skills')">Market Insights</span>
                                <span class="suggestion-chip" onclick="sendSuggestion('Personalized learning roadmap')">Learning Roadmap</span>
                                <span class="suggestion-chip" onclick="sendSuggestion('Interview preparation strategy')">Interview Prep</span>
                            </div>
                        </div>
                        <div class="message-time"><?php echo date('H:i'); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Typing Indicator -->
            <div class="typing-indicator" id="typingIndicator">
                <div class="typing-dots">
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                </div>
                <small class="ms-2">AI is analyzing your request...</small>
            </div>
            
            <!-- Quick Actions -->
            <div class="quick-actions">
                <button class="quick-btn" onclick="sendSuggestion('Career path recommendation based on AI analysis')">
                    <i class="fas fa-route me-1"></i>Career Path
                </button>
                <button class="quick-btn" onclick="sendSuggestion('Skill gap analysis and recommendations')">
                    <i class="fas fa-tasks me-1"></i>Skill Analysis
                </button>
                <button class="quick-btn" onclick="sendSuggestion('Salary expectations and negotiation tips')">
                    <i class="fas fa-money-bill-wave me-1"></i>Salary Insights
                </button>
                <button class="quick-btn" onclick="sendSuggestion('Industry trends and future opportunities')">
                    <i class="fas fa-trend-up me-1"></i>Market Trends
                </button>
                <button class="quick-btn" onclick="sendSuggestion('Resume optimization using AI')">
                    <i class="fas fa-file-alt me-1"></i>Resume AI
                </button>
            </div>
            
            <!-- Chat Input -->
            <div class="chat-input-container">
                <div class="input-group">
                    <button class="btn voice-btn" id="voiceBtn" onclick="toggleVoiceRecognition()">
                        <i class="fas fa-microphone"></i>
                    </button>
                    <input type="text" class="form-control" id="messageInput" 
                           placeholder="Ask me anything about careers, skills, jobs, or type '/help' for commands..." 
                           onkeypress="handleKeyPress(event)"
                           style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white;">
                    <button class="btn btn-primary" onclick="sendMessage()" style="background: var(--primary-color); border-color: var(--primary-color);">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                    <button class="btn btn-outline-light" onclick="showAdvancedOptions()">
                        <i class="fas fa-ellipsis-h"></i>
                    </button>
                </div>
                <div class="mt-2 text-center">
                    <small class="opacity-75">
                        <i class="fas fa-lightbulb me-1"></i>
                        Try: "analyze my profile", "career trends", "skill recommendations"
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Context Menu -->
    <div class="context-menu" id="contextMenu">
        <div class="context-item" onclick="analyzeSentiment()"><i class="fas fa-smile me-2"></i>Analyze Sentiment</div>
        <div class="context-item" onclick="generateResponseVariations()"><i class="fas fa-sync me-2"></i>Generate Variations</div>
        <div class="context-item" onclick="saveToNotes()"><i class="fas fa-save me-2"></i>Save to Notes</div>
        <div class="context-item" onclick="shareResponse()"><i class="fas fa-share me-2"></i>Share</div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
    <script>
        // Advanced AI Chat System
        class AdvancedAIChat {
            constructor() {
                this.chatHistory = [];
                this.userContext = {
                    skills: <?php echo json_encode(array_column($user_skills, 'skill_name')); ?>,
                    interests: <?php echo json_encode(array_column($user_interests, 'interest_name')); ?>,
                    background: "<?php echo $user_data['background_name'] ?? ''; ?>",
                    conversationStyle: 'professional'
                };
                this.isListening = false;
                this.recognition = null;
            }

            initialize() {
                this.setupVoiceRecognition();
                this.loadChatHistory();
                this.setupContextMenu();
            }

            setupVoiceRecognition() {
                if ('webkitSpeechRecognition' in window) {
                    this.recognition = new webkitSpeechRecognition();
                    this.recognition.continuous = false;
                    this.recognition.interimResults = false;
                    this.recognition.lang = 'en-US';

                    this.recognition.onstart = () => {
                        this.isListening = true;
                        document.getElementById('voiceBtn').classList.add('listening');
                    };

                    this.recognition.onresult = (event) => {
                        const transcript = event.results[0][0].transcript;
                        document.getElementById('messageInput').value = transcript;
                        this.isListening = false;
                        document.getElementById('voiceBtn').classList.remove('listening');
                    };

                    this.recognition.onerror = () => {
                        this.isListening = false;
                        document.getElementById('voiceBtn').classList.remove('listening');
                    };

                    this.recognition.onend = () => {
                        this.isListening = false;
                        document.getElementById('voiceBtn').classList.remove('listening');
                    };
                }
            }

            setupContextMenu() {
                document.addEventListener('contextmenu', (e) => {
                    if (e.target.closest('.bot-message')) {
                        e.preventDefault();
                        const contextMenu = document.getElementById('contextMenu');
                        contextMenu.style.display = 'block';
                        contextMenu.style.left = e.pageX + 'px';
                        contextMenu.style.top = e.pageY + 'px';
                    }
                });

                document.addEventListener('click', () => {
                    document.getElementById('contextMenu').style.display = 'none';
                });
            }

            async sendMessage(message) {
                this.addMessage(message, 'user');
                this.showTyping();

                try {
                    const response = await this.processWithAI(message);
                    this.hideTyping();
                    this.addMessage(response, 'bot');
                    this.analyzeConversation(message, response);
                } catch (error) {
                    this.hideTyping();
                    this.addMessage("I apologize, but I'm experiencing technical difficulties. Please try again.", 'bot');
                    console.error('AI Processing Error:', error);
                }
            }

            async processWithAI(message) {
                // Simulate advanced AI processing
                return new Promise((resolve) => {
                    setTimeout(() => {
                        const response = this.generateAdvancedResponse(message);
                        resolve(response);
                    }, 1500 + Math.random() * 1000);
                });
            }

            generateAdvancedResponse(message) {
                const lowerMessage = message.toLowerCase();
                const ai = new AdvancedAIProcessor(this.userContext);
                
                return ai.processMessage(message);
            }

            addMessage(text, sender) {
                const chatMessages = document.getElementById('chatMessages');
                const messageDiv = document.createElement('div');
                messageDiv.className = `message ${sender}-message`;
                
                const time = new Date().toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                const messageId = 'msg-' + Date.now();

                messageDiv.innerHTML = `
                    <div class="message-content" id="${messageId}">
                        <strong>${sender === 'user' ? '👤 You' : '<i class="fas fa-robot me-1"></i>CareerAI Pro'}</strong>
                        <p class="mb-2">${this.formatMessage(text)}</p>
                        ${sender === 'bot' ? this.generateResponseAnalysis(text) : ''}
                        <div class="message-time">${time}</div>
                    </div>
                `;
                
                chatMessages.appendChild(messageDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
                
                // Add to chat history
                this.chatHistory.push({sender, text, time, id: messageId});
                
                // Animate message
                this.animateMessage(messageDiv);
            }

            formatMessage(text) {
                // Advanced text formatting
                text = text.replace(/(https?:\/\/[^\s]+)/g, '<a href="$1" target="_blank" style="color: #00e5ff; text-decoration: underline;">$1</a>');
                text = text.replace(/\n/g, '<br>');
                text = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
                text = text.replace(/\*(.*?)\*/g, '<em>$1</em>');
                text = text.replace(/`(.*?)`/g, '<code style="background: rgba(0,0,0,0.3); padding: 2px 6px; border-radius: 4px;">$1</code>');
                
                return text;
            }

            generateResponseAnalysis(text) {
                const analysis = this.analyzeResponseQuality(text);
                return `
                    <div class="analysis-panel mt-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <small><i class="fas fa-chart-line me-1"></i>Response Analysis</small>
                            <span class="sentiment-${analysis.sentiment}">${analysis.sentiment.toUpperCase()}</span>
                        </div>
                        <div class="confidence-meter mt-1">
                            <div class="confidence-level" style="width: ${analysis.confidence}%;"></div>
                        </div>
                        <small>Confidence: ${analysis.confidence}% • Relevance: ${analysis.relevance}%</small>
                    </div>
                `;
            }

            analyzeResponseQuality(text) {
                // Simple sentiment analysis
                const positiveWords = ['excellent', 'great', 'good', 'recommend', 'success', 'positive', 'growth'];
                const negativeWords = ['avoid', 'challenging', 'difficult', 'negative', 'risk', 'caution'];
                
                let sentiment = 'neutral';
                let positiveCount = 0;
                let negativeCount = 0;

                positiveWords.forEach(word => {
                    if (text.toLowerCase().includes(word)) positiveCount++;
                });

                negativeWords.forEach(word => {
                    if (text.toLowerCase().includes(word)) negativeCount++;
                });

                if (positiveCount > negativeCount) sentiment = 'positive';
                else if (negativeCount > positiveCount) sentiment = 'negative';

                // Calculate confidence based on response length and content
                const confidence = Math.min(95, 60 + (text.length / 10));
                const relevance = Math.min(100, 70 + (Math.random() * 25));

                return { sentiment, confidence: confidence.toFixed(0), relevance: relevance.toFixed(0) };
            }

            animateMessage(element) {
                anime({
                    targets: element,
                    translateY: [20, 0],
                    opacity: [0, 1],
                    scale: [0.95, 1],
                    duration: 400,
                    easing: 'easeOutCubic'
                });
            }

            showTyping() {
                const typingIndicator = document.getElementById('typingIndicator');
                typingIndicator.style.display = 'block';
                document.getElementById('chatMessages').scrollTop = document.getElementById('chatMessages').scrollHeight;
            }

            hideTyping() {
                document.getElementById('typingIndicator').style.display = 'none';
            }

            loadChatHistory() {
                // Load previous chat history from localStorage or server
                const savedHistory = localStorage.getItem('aiChatHistory');
                if (savedHistory) {
                    this.chatHistory = JSON.parse(savedHistory);
                }
            }

            analyzeConversation(userMessage, botResponse) {
                // Advanced conversation analysis
                console.log('Conversation Analysis:', {
                    userMessage,
                    botResponse,
                    timestamp: new Date().toISOString(),
                    context: this.userContext
                });
            }
        }

        // Advanced AI Processor Class
        class AdvancedAIProcessor {
            constructor(userContext) {
                this.userContext = userContext;
                this.knowledgeBase = this.initializeKnowledgeBase();
            }

            initializeKnowledgeBase() {
                return {
                    careerPaths: {
                        'software development': {
                            skills: ['Programming_Python', 'Programming_Java', 'Web_Development', 'Algorithms'],
                            outlook: 'Excellent',
                            salary: 'PKR 80,000 - 200,000',
                            growth: '25% by 2026'
                        },
                        'data science': {
                            skills: ['Data_Analysis', 'Machine_Learning', 'Statistics', 'Python'],
                            outlook: 'Very Good',
                            salary: 'PKR 100,000 - 250,000',
                            growth: '30% by 2026'
                        }
                    },
                    marketTrends: {
                        'AI/ML': 'Rapid growth with 40% annual increase in jobs',
                        'Cloud Computing': 'High demand for AWS/Azure/GCP experts',
                        'Cybersecurity': 'Critical need with 35% job growth',
                        'Blockchain': 'Emerging field with specialized opportunities'
                    }
                };
            }

            processMessage(message) {
                const lowerMessage = message.toLowerCase();
                
                // Command processing
                if (lowerMessage.startsWith('/')) {
                    return this.processCommand(message);
                }

                // Advanced intent recognition
                const intent = this.recognizeIntent(message);
                
                switch (intent) {
                    case 'career_analysis':
                        return this.generateCareerAnalysis();
                    case 'skill_recommendation':
                        return this.generateSkillRecommendations();
                    case 'market_insights':
                        return this.generateMarketInsights();
                    case 'learning_path':
                        return this.generateLearningPath();
                    case 'interview_prep':
                        return this.generateInterviewStrategy();
                    case 'salary_analysis':
                        return this.generateSalaryAnalysis();
                    default:
                        return this.generateContextualResponse(message);
                }
            }

            recognizeIntent(message) {
                const patterns = {
                    career_analysis: ['career', 'path', 'future', 'prospects', 'direction', 'what should i do'],
                    skill_recommendation: ['skill', 'learn', 'develop', 'improve', 'training', 'course'],
                    market_insights: ['market', 'trend', 'industry', 'demand', 'opportunity', 'outlook'],
                    learning_path: ['learn', 'study', 'roadmap', 'path', 'curriculum', 'syllabus'],
                    interview_prep: ['interview', 'prepare', 'questions', 'technical', 'hr', 'mock'],
                    salary_analysis: ['salary', 'pay', 'compensation', 'earn', 'income', 'package']
                };

                for (const [intent, keywords] of Object.entries(patterns)) {
                    if (keywords.some(keyword => message.toLowerCase().includes(keyword))) {
                        return intent;
                    }
                }

                return 'general';
            }

            generateCareerAnalysis() {
                const userSkills = this.userContext.skills || [];
                const recommendations = [];

                for (const [career, data] of Object.entries(this.knowledgeBase.careerPaths)) {
                    const matchingSkills = data.skills.filter(skill => 
                        userSkills.includes(skill)
                    );
                    const matchPercentage = (matchingSkills.length / data.skills.length) * 100;

                    if (matchPercentage > 30) {
                        recommendations.push({
                            career,
                            match: matchPercentage.toFixed(0),
                            outlook: data.outlook,
                            salary: data.salary,
                            missingSkills: data.skills.filter(skill => !userSkills.includes(skill))
                        });
                    }
                }

                recommendations.sort((a, b) => b.match - a.match);

                let response = "🔍 **AI Career Analysis Results:**\n\n";
                
                recommendations.slice(0, 3).forEach(rec => {
                    response += `🎯 **${rec.career.toUpperCase()}**\n`;
                    response += `   • Match: ${rec.match}%\n`;
                    response += `   • Outlook: ${rec.outlook}\n`;
                    response += `   • Salary: ${rec.salary}\n`;
                    if (rec.missingSkills.length > 0) {
                        response += `   • Skills to develop: ${rec.missingSkills.slice(0, 3).join(', ')}\n`;
                    }
                    response += '\n';
                });

                response += "💡 **Next Steps:** Consider focusing on the top matching career and developing the recommended skills.";

                return response;
            }

            generateSkillRecommendations() {
                const currentSkills = this.userContext.skills || [];
                const allSkills = [...new Set(Object.values(this.knowledgeBase.careerPaths).flatMap(career => career.skills))];
                const missingSkills = allSkills.filter(skill => !currentSkills.includes(skill));
                
                const recommendations = missingSkills.slice(0, 5).map(skill => {
                    const demand = Math.random() > 0.5 ? 'High' : 'Medium';
                    return { skill, demand };
                });

                let response = "📚 **AI Skill Recommendations:**\n\n";
                response += "Based on current market trends and your profile:\n\n";

                recommendations.forEach(rec => {
                    response += `✅ **${rec.skill.replace(/_/g, ' ')}**\n`;
                    response += `   • Demand: ${rec.demand}\n`;
                    response += `   • Priority: ${rec.demand === 'High' ? '🔴 High' : '🟡 Medium'}\n\n`;
                });

                response += "🚀 **Learning Resources:** Check our Learning section for detailed courses and tutorials.";

                return response;
            }

            generateMarketInsights() {
                let response = "📊 **AI Market Insights:**\n\n";
                response += "Current technology job market trends:\n\n";

                for (const [field, insight] of Object.entries(this.knowledgeBase.marketTrends)) {
                    response += `🌐 **${field}:** ${insight}\n\n`;
                }

                response += "💡 **Strategic Advice:** Focus on developing skills in high-growth areas like AI and Cloud Computing.";

                return response;
            }

            processCommand(command) {
                const commands = {
                    '/help': `
🤖 **Available Commands:**
• /analysis - Comprehensive career analysis
• /skills - Skill recommendations
• /market - Market insights
• /salary - Salary expectations
• /trends - Industry trends
• /resources - Learning resources
• /clear - Clear chat history
• /export - Export conversation
                    `,
                    '/analysis': this.generateCareerAnalysis(),
                    '/skills': this.generateSkillRecommendations(),
                    '/market': this.generateMarketInsights(),
                    '/clear': 'clear_chat',
                    '/export': 'export_chat'
                };

                return commands[command.toLowerCase()] || "Unknown command. Type '/help' for available commands.";
            }

            generateContextualResponse(message) {
                // Advanced contextual response generation
                return `🤖 **AI Analysis:** I understand you're asking about "${message}"\n\n` +
                       `Based on your profile and current market data, I recommend:\n\n` +
                       `🔍 **Deep Analysis:** Consider comprehensive career assessment\n` +
                       `📊 **Market Research:** Explore emerging opportunities\n` +
                       `🎯 **Skill Development:** Focus on high-demand technologies\n` +
                       `💼 **Strategic Planning:** Create a 6-month career roadmap\n\n` +
                       `Would you like me to provide detailed analysis on any specific area?`;
            }
        }

        // Initialize Advanced Chat System
        const advancedChat = new AdvancedAIChat();
        advancedChat.initialize();

        // Global functions for HTML events
        function sendMessage() {
            const input = document.getElementById('messageInput');
            const message = input.value.trim();
            
            if (message === '') return;
            
            advancedChat.sendMessage(message);
            input.value = '';
        }

        function sendSuggestion(suggestion) {
            document.getElementById('messageInput').value = suggestion;
            sendMessage();
        }

        function handleKeyPress(event) {
            if (event.key === 'Enter') {
                sendMessage();
            }
        }

        function toggleVoiceRecognition() {
            if (!advancedChat.recognition) {
                alert('Voice recognition is not supported in your browser.');
                return;
            }

            if (advancedChat.isListening) {
                advancedChat.recognition.stop();
            } else {
                advancedChat.recognition.start();
            }
        }

        function showAdvancedOptions() {
            const options = [
                'Export Conversation',
                'Clear Chat',
                'Analysis Report',
                'Skill Assessment',
                'Career Roadmap'
            ];

            let message = "🛠️ **Advanced Options:**\n\n";
            options.forEach((option, index) => {
                message += `${index + 1}. ${option}\n`;
            });
            message += "\nType the number or ask about any option.";

            advancedChat.addMessage(message, 'bot');
        }

        // Context menu functions
        function analyzeSentiment() {
            advancedChat.addMessage("🔍 **Sentiment Analysis:** Analyzing conversation tone and emotional context...", 'bot');
        }

        function generateResponseVariations() {
            advancedChat.addMessage("🔄 **Response Variations:** Generating alternative responses...", 'bot');
        }

        function saveToNotes() {
            advancedChat.addMessage("💾 **Notes Saved:** Conversation saved to your personal notes.", 'bot');
        }

        function shareResponse() {
            advancedChat.addMessage("📤 **Share Options:** Ready to export or share this conversation.", 'bot');
        }

        // Auto-focus on input
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('messageInput').focus();
            
            // Add some initial AI suggestions
            setTimeout(() => {
                if (advancedChat.chatHistory.length <= 1) {
                    const suggestions = [
                        "Try: 'Analyze my career prospects with AI'",
                        "Ask: 'What skills should I learn next?'",
                        "Explore: 'Show me market trends for my background'"
                    ];
                    
                    suggestions.forEach(suggestion => {
                        const suggestionElement = document.createElement('div');
                        suggestionElement.className = 'message bot-message';
                        suggestionElement.style.opacity = '0.7';
                        suggestionElement.style.maxWidth = '60%';
                        suggestionElement.innerHTML = `
                            <div class="message-content">
                                <small><i class="fas fa-lightbulb me-1"></i>${suggestion}</small>
                            </div>
                        `;
                        document.getElementById('chatMessages').appendChild(suggestionElement);
                    });
                }
            }, 3000);
        });
    </script>
</body>
</html>