<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Darko - Your Movie Destination</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="film.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&display=swap" rel="stylesheet">
</head>
<body>
    <header class="header-darko-final">
        <div class="header-darko-inner">
            <div class="header-logo-area">
                <a href="home.php" class="logo-link-darko">
                    <img src="https://mir-s3-cdn-cf.behance.net/projects/404/6a14a880824599.Y3JvcCw4NjIsNjc1LDE2OCww.jpg" alt="Darko Logo" class="header-logo-darko">
                </a>
            </div>
            <nav class="header-nav-darko">
                <a href="home.php" class="nav-link-darko">Home</a>
                <a href="category.php" class="nav-link-darko">Categories</a>
                <a href="live.php" class="nav-link-darko">Live TV <span class="live-dot-darko"></span></a>
                <a href="myProduct.php" class="nav-link-darko">My List</a>
            </nav>
            <div class="header-actions-darko">
                <form action="search.php" method="GET" class="header-search-form-darko">
                    <input type="text" name="query" class="header-search-input-darko" placeholder="Search movies...">
                    <button type="submit" class="header-search-btn-darko"><i class="fas fa-search"></i></button>
                </form>
                <a href="#" class="header-admin-darko" onclick="toggleChatPanel()">
                    <i class="fas fa-user"></i> <span>Admin Chat</span>
                </a>
                <a href="login.php" class="header-signin-darko">
                    <span>Sign In</span> <i class="fas fa-sign-in-alt"></i>
                </a>
            </div>
        </div>
    </header>

    <!-- Chat Panel -->
    <div id="chatPanel" class="chat-panel">
        <div class="chat-header">
            <div class="chat-header-info">
                <img src="https://via.placeholder.com/40" alt="Admin Profile" class="chat-header-avatar">
                <div>
                    <h3>Admin</h3>
                    <span class="chat-header-status">Online</span>
                </div>
            </div>
            <button onclick="toggleChatPanel()" class="close-btn">&times;</button>
        </div>
        <div class="chat-messages-container">
            <div class="chat-messages">
                <!-- Messages will be displayed here -->
            </div>
        </div>
        <div class="chat-input">
            <input type="text" id="messageInput" placeholder="Type a message...">
            <button onclick="sendMessage()" class="chat-send-btn"><i class="fas fa-paper-plane"></i></button>
        </div>
    </div>

    <div class="container">
        <header class="row">


        




            <div class="navbar ">
                <button class="navbar-menu-btn">
                    <span class="one"></span>
                    <span class="two"></span>
                    <span class="three"></span>
                </button>

                <a href="#" class="navbar-brand">
                <img src="https://cdn.dribbble.com/users/4716106/screenshots/10854083/darko.jpg" alt="Darko Logo" class="logo-img" />
                </a>

               





               

            </div>



            <div class="filter-bar-beautiful">
                <select name="genre" class="filter-select" id="genreFilter" data-filter="genre">
                    <option value="all genres">All Genres</option>
                    <option value="action">Action</option>
                    <option value="adventure">Adventure</option>
                    <option value="animal">Animal</option>
                    <option value="animation">Animation</option>
                    <option value="biography">Biography</option>
                    <option value="drama">Drama</option>
                    <option value="fantasy">Fantasy</option>
                    <option value="horror">Horror</option>
                    <option value="scifi">Sci-fi</option>
                    <option value="war">War</option>
                </select>
                <select name="year" class="filter-select" id="yearFilter" data-filter="year">
                    <option value="all years">All years</option>
                    <option value="2020-2025">2020-2025</option>
                    <option value="2010-2019">2010-2019</option>
                    <option value="2000-2009">2000-2009</option>
                    <option value="1980-1999">1980-1999</option>
                </select>
                <select name="language" class="filter-select" id="languageFilter" data-filter="language">
                    <option value="all languages">All Languages</option>
                    <option value="Tamil">Tamil</option>
                    <option value="English">English</option>
                    <option value="Korean">Korean</option>
                    <option value="Sinhala">Sinhala</option>
                    <option value="Hindi">Hindi</option>
                </select>
            </div>








        </header>

    </div>


    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script src="main.js"></script>
    <script src="script.js"></script>
</body>

</html>

<style>
.chat-panel {
    position: fixed;
    top: 0;
    right: -100%;
    width: 375px;
    height: 100%;
    background: #141414;
    box-shadow: -2px 0 10px rgba(0,0,0,0.2);
    transition: right 0.3s ease;
    z-index: 1000;
    display: flex;
    flex-direction: column;
}

.chat-panel.open {
    right: 0;
}

.chat-header {
    padding: 12px;
    background: #000;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #222;
}

.chat-header-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.chat-header-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
}

.chat-header h3 {
    color: #fff;
    margin: 0;
    font-size: 18px;
}

.chat-header-status {
    color: #888;
    font-size: 14px;
}

.chat-messages-container {
    flex: 1;
    overflow-y: auto;
    padding: 10px;
    background: #181818;
}

.chat-messages {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.chat-message {
    max-width: 80%;
    padding: 10px 15px;
    border-radius: 20px;
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.message-time {
    font-size: 12px;
    color: #888;
    text-align: right;
}

.typing-dot {
    display: inline-block;
    width: 6px;
    height: 6px;
    background: #888;
    border-radius: 50%;
    margin: 0 2px;
    animation: typing 1.4s infinite ease-in-out;
}

.typing-dot:nth-child(1) { animation-delay: 0.3s; }
.typing-dot:nth-child(2) { animation-delay: 0.6s; }
.typing-dot:nth-child(3) { animation-delay: 0.9s; }

@keyframes typing {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
}

.message-sent {
    background: #e50914;
    color: white;
    margin-left: auto;
    border-bottom-right-radius: 5px;
}

.message-received {
    background: #222;
    color: white;
    margin-right: auto;
    border-bottom-left-radius: 5px;
}

.chat-input {
    padding: 10px;
    background: #181818;
    display: flex;
    gap: 10px;
    border-top: 1px solid #222;
}

.chat-input input {
    flex: 1;
    padding: 12px;
    border: none;
    background: #222;
    color: #fff;
    border-radius: 25px;
    font-size: 16px;
}

.chat-send-btn {
    background: #e50914;
    border: none;
    color: white;
    padding: 12px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}

.chat-send-btn:hover {
    background: #b20710;
}

.chat-panel.open {
    right: 0;
}

.chat-header {
    padding: 1rem;
    background: #000;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #fff;
}

.close-btn {
    background: none;
    border: none;
    color: #fff;
    font-size: 1.5rem;
    cursor: pointer;
    padding: 0.5rem;
}

.chat-search {
    padding: 1rem;
    background: #181818;
    display: flex;
    gap: 0.5rem;
}

.chat-search input {
    flex: 1;
    padding: 0.5rem;
    border: none;
    background: #222;
    color: #fff;
    border-radius: 4px;
}

.chat-search button {
    background: #e50914;
    border: none;
    color: #fff;
    padding: 0.5rem 1rem;
    border-radius: 4px;
    cursor: pointer;
}

.chat-users-container {
    background: #181818;
    padding: 1rem;
    height: 200px;
    border-bottom: 1px solid #222;
}

.chat-users {
    margin-top: 1rem;
    height: 150px;
    overflow-y: auto;
}

.chat-user {
    display: flex;
    align-items: center;
    padding: 0.8rem;
    border-radius: 8px;
    margin-bottom: 0.5rem;
    cursor: pointer;
    transition: background-color 0.3s;
}

.chat-user:hover {
    background: #222;
}

.chat-user img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    margin-right: 1rem;
}

.chat-user-name {
    color: #fff;
    font-weight: 500;
}

.chat-messages {
    flex: 1;
    padding: 1rem;
    overflow-y: auto;
    background: #181818;
}

.chat-input {
    padding: 1rem;
    background: #181818;
    display: flex;
    gap: 0.5rem;
}

.chat-input input {
    flex: 1;
    padding: 0.5rem;
    border: none;
    background: #222;
    color: #fff;
    border-radius: 4px;
}

.chat-input button {
    background: #e50914;
    border: none;
    color: #fff;
    padding: 0.5rem 1rem;
    border-radius: 4px;
    cursor: pointer;
}

.chat-user {
    padding: 0.5rem;
    border-radius: 4px;
    margin-bottom: 0.5rem;
    cursor: pointer;
    transition: background-color 0.3s;
}

.chat-user:hover {
    background: #222;
}

.chat-message {
    margin-bottom: 1rem;
    padding: 0.5rem;
    border-radius: 4px;
}

.message-sent {
    background: #e50914;
    color: white;
    margin-left: auto;
}

.message-received {
    background: #222;
    color: white;
}

.header-darko-final {
    width: 100%;
    background: #111;
    box-shadow: 0 2px 12px #000a;
    position: sticky;
    top: 0;
    z-index: 100;
}
.header-darko-inner {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 32px;
    height: 96px;
    gap: 32px;
}
.header-logo-area {
    display: flex;
    align-items: center;
    flex: 0 0 auto;
}
.logo-link-darko {
    display: flex;
    align-items: center;
}
.header-logo-darko {
    height: 64px;
    width: auto;
    object-fit: contain;
    display: block;
    margin-right: 12px;
}
.header-nav-darko {
    display: flex;
    align-items: center;
    gap: 48px;
    flex: 1 1 auto;
    justify-content: center;
    background: none;
    box-shadow: none;
    padding: 0;
}
.nav-link-darko {
    color: #fff;
    font-family: 'Montserrat', Arial, sans-serif;
    font-weight: 800;
    font-size: 1.25rem;
    text-decoration: none;
    letter-spacing: 0.5px;
    transition: color 0.2s;
    position: relative;
    padding: 8px 0;
    background: none;
    border-radius: 0;
    box-shadow: none;
    display: flex;
    align-items: center;
}
.nav-link-darko:hover, .nav-link-darko.active {
    color: #e50914;
}
.live-dot-darko {
    display: inline-block;
    width: 8px;
    height: 8px;
    background: #e50914;
    border-radius: 50%;
    margin-left: 4px;
    vertical-align: middle;
}
.header-actions-darko {
    display: flex;
    align-items: center;
    gap: 18px;
    flex: 0 0 auto;
}
.header-search-form-darko {
    display: flex;
    align-items: center;
    background: #181818;
    border-radius: 32px;
    padding: 0 14px;
    box-shadow: 0 2px 8px #0004;
    width: 260px;
    max-width: 100%;
    margin-right: 10px;
}
.header-search-input-darko {
    background: transparent;
    border: none;
    outline: none;
    color: #fff;
    font-size: 1.05rem;
    padding: 12px 8px;
    flex: 1;
    font-family: 'Montserrat', Arial, sans-serif;
}
.header-search-btn-darko {
    background: none;
    border: none;
    color: #e50914;
    font-size: 1.2rem;
    cursor: pointer;
    padding: 0 6px;
    transition: color 0.2s;
}
.header-search-btn-darko:hover {
    color: #fff;
}
.header-admin-darko, .header-signin-darko {
    color: #fff;
    font-family: 'Montserrat', Arial, sans-serif;
    font-weight: 700;
    font-size: 1.05rem;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: color 0.2s;
}
.header-admin-darko:hover, .header-signin-darko:hover {
    color: #e50914;
}
@media (max-width: 1100px) {
    .header-darko-inner {
        padding: 0 10px;
        gap: 10px;
    }
    .header-nav-darko {
        gap: 18px;
    }
    .header-logo-darko {
        height: 44px;
    }
    .header-search-form-darko {
        width: 140px;
    }
}
@media (max-width: 800px) {
    .header-darko-inner {
        flex-direction: column;
        align-items: stretch;
        height: auto;
        gap: 0;
        padding: 0 2px;
    }
    .header-nav-darko, .header-actions-darko {
        justify-content: center;
        margin: 0;
        width: 100%;
    }
    .header-nav-darko {
        gap: 10px;
        margin: 0 0 8px 0;
    }
    .header-search-form-darko {
        width: 100%;
        min-width: 0;
        margin: 0 0 8px 0;
    }
    .header-logo-darko {
        height: 32px;
    }
}
.filter-bar-beautiful {
    display: flex;
    justify-content: flex-start;
    align-items: center;
    gap: 32px;
    background: #1a2233;
    border-radius: 28px;
    padding: 28px 40px;
    margin: 32px 0;
    box-shadow: 0 4px 24px #0002;
    max-width: 900px;
    margin-left: auto;
    margin-right: auto;
}
.filter-select {
    background: #232c3d;
    color: #fff;
    border: none;
    border-radius: 18px;
    padding: 12px 28px;
    font-size: 1.08rem;
    font-family: 'Montserrat', Arial, sans-serif;
    font-weight: 600;
    box-shadow: 0 2px 8px #0001;
    transition: all 0.3s ease;
    outline: none;
    cursor: pointer;
}
.filter-select:hover {
    background: #2a3447;
    transform: translateY(-1px);
}
.filter-select:focus {
    border: 2px solid #e50914;
    box-shadow: 0 0 0 2px #e5091440;
}
@media (max-width: 700px) {
    .filter-bar-beautiful {
        flex-direction: column;
        gap: 18px;
        padding: 18px 10px;
    }
    .filter-select {
        width: 100%;
        min-width: 0;
    }
}
</style>

<script>
    function toggleChatPanel() {
        const panel = document.getElementById('chatPanel');
        panel.classList.toggle('open');
    }

    function searchUsers() {
        const searchInput = document.getElementById('userSearch');
        const searchTerm = searchInput.value.toLowerCase();
        const users = document.querySelectorAll('.chat-user');
        
        users.forEach(user => {
            const userName = user.querySelector('.chat-user-name').textContent.toLowerCase();
            if (userName.includes(searchTerm)) {
                user.style.display = 'flex';
            } else {
                user.style.display = 'none';
            }
        });
    }

    // Function to add a new user to the chat panel
    function addUserToChat(userId, userName, userImage) {
        const usersContainer = document.querySelector('.chat-users');
        
        // Create user element
        const userElement = document.createElement('div');
        userElement.className = 'chat-user';
        userElement.innerHTML = `
            <img src="${userImage}" alt="${userName}'s profile">
            <span class="chat-user-name">${userName}</span>
        `;
        
        // Add click handler to select user
        userElement.addEventListener('click', function() {
            // TODO: Implement user selection logic
            console.log('Selected user:', userName);
        });
        
        // Add to users container
        usersContainer.appendChild(userElement);
    }

    // Example: Add users when the chat panel opens
    document.querySelector('.header-admin-darko').addEventListener('click', function() {
        // TODO: Replace with actual user data from server
        const users = [
            { id: 1, name: 'John Doe', image: 'https://via.placeholder.com/40' },
            { id: 2, name: 'Jane Smith', image: 'https://via.placeholder.com/40' },
            { id: 3, name: 'Bob Johnson', image: 'https://via.placeholder.com/40' }
        ];
        
        // Clear existing users
        document.querySelector('.chat-users').innerHTML = '';
        
        // Add users
        users.forEach(user => {
            addUserToChat(user.id, user.name, user.image);
        });
    });

    function sendMessage() {
        const messageInput = document.getElementById('messageInput');
        const message = messageInput.value.trim();
        if (message) {
            const messagesContainer = document.querySelector('.chat-messages');
            
            // Create new message element
            const messageElement = document.createElement('div');
            messageElement.className = 'chat-message message-sent';
            messageElement.innerHTML = `
                <div>${message}</div>
                <span class="message-time">${new Date().toLocaleTimeString()}</span>
            `;
            
            // Add to messages container
            messagesContainer.appendChild(messageElement);
            
            // Scroll to bottom
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
            
            // Clear input
            messageInput.value = '';
            
            // Add typing indicator
            addTypingIndicator();
            
            // Simulate receiving a response
            setTimeout(() => {
                addReceivedMessage('This is a test response');
                removeTypingIndicator();
            }, 1500);
        }
    }

    function addReceivedMessage(message) {
        const messagesContainer = document.querySelector('.chat-messages');
        
        // Create received message element
        const messageElement = document.createElement('div');
        messageElement.className = 'chat-message message-received';
        messageElement.innerHTML = `
            <div>${message}</div>
            <span class="message-time">${new Date().toLocaleTimeString()}</span>
        `;
        
        // Add to messages container
        messagesContainer.appendChild(messageElement);
        
        // Scroll to bottom
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    function addTypingIndicator() {
        const messagesContainer = document.querySelector('.chat-messages');
        
        // Create typing indicator
        const typingElement = document.createElement('div');
        typingElement.className = 'chat-message message-received';
        typingElement.innerHTML = `
            <div>
                <span class="typing-dot"></span>
                <span class="typing-dot"></span>
                <span class="typing-dot"></span>
            </div>
        `;
        
        // Add to messages container
        messagesContainer.appendChild(typingElement);
        
        // Scroll to bottom
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    function removeTypingIndicator() {
        const messagesContainer = document.querySelector('.chat-messages');
        const typingElement = messagesContainer.querySelector('.typing-dot');
        if (typingElement) {
            typingElement.parentElement.parentElement.remove();
        }
    }

    // Add some example messages when the chat opens
    document.querySelector('.header-admin-darko').addEventListener('click', function() {
        // Add some example messages
        addReceivedMessage('Welcome to the admin chat!');
        addReceivedMessage('How can I assist you today?');
    });

    // Handle Enter key for sending messages
    document.getElementById('messageInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });

    // Close panel when clicking outside
    document.addEventListener('click', function(event) {
        const panel = document.getElementById('chatPanel');
        if (!panel.contains(event.target) && !event.target.closest('.header-admin-darko')) {
            panel.classList.remove('open');
        }
    });

    // Prevent panel from closing when clicking inside
    document.getElementById('chatPanel').addEventListener('click', function(event) {
        event.stopPropagation();
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filters = document.querySelectorAll('.filter-select');
    const movieGrid = document.querySelector('.movie-grid-netflix-enhanced');
    
    // Add loading state class
    function setLoading(isLoading) {
        if (isLoading) {
            movieGrid.classList.add('loading');
        } else {
            movieGrid.classList.remove('loading');
        }
    }

    // Handle filter changes
    filters.forEach(filter => {
        filter.addEventListener('change', function() {
            setLoading(true);
            
            // Get all current filter values
            const genre = document.getElementById('genreFilter').value;
            const year = document.getElementById('yearFilter').value;
            const language = document.getElementById('languageFilter').value;
            
            // Create URL with filter parameters
            const url = new URL(window.location.href);
            url.searchParams.set('genre', genre);
            url.searchParams.set('year', year);
            url.searchParams.set('language', language);
            
            // Fetch filtered results
            fetch(url.toString())
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newMovies = doc.querySelector('.movie-grid-netflix-enhanced');
                    
                    if (newMovies) {
                        movieGrid.innerHTML = newMovies.innerHTML;
                    }
                    setLoading(false);
                })
                .catch(error => {
                    console.error('Error:', error);
                    setLoading(false);
                });
        });
    });
});
</script>