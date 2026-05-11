<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Spread dashboard</title>
    @vite('resources/css/app.css')
    <script src="https://cdn.jsdelivr.net/npm/heroicons@2.0.18/outline/index.min.js"></script>
</head>
<body class="bg-slate-900">
    <nav class="bg-slate-900 border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-2">
                    <div class=" rounded flex items-center justify-center text-white text-2xl font-mono font-bold">
                        #
                    </div>
                    <span class="text-white font-semibold text-lg">Spread</span>
                </div>

                <div class="hidden md:flex items-center gap-8">
                    <div class="flex items-center gap-6">
                        <div class="group">
                            <button class="text-slate-300 hover:text-white flex items-center gap-1 transition">
                                Product
                            </button>
                        </div>

                        <div class="group">
                            <button class="text-slate-300 hover:text-white flex items-center gap-1 transition">
                                About We
                            </button>
                        </div>

                        <a href="#" class="text-slate-300 hover:text-white transition">
                            Request a demo
                        </a>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="hidden md:flex items-center gap-4">
                        <button id="getSpreadBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition font-medium">
                            Get Spread free
                        </button>
                    </div>

                    <button id="mobileMenuBtn" class="md:hidden text-slate-300 hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>

                    <button id="mobileMenuCloseBtn" class="hidden md:hidden text-slate-300 hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <div id="mobileMenu" class="hidden md:hidden pb-4">
                <a href="#" class="block text-slate-300 hover:text-white py-2 transition">Product</a>
                <a href="#" class="block text-slate-300 hover:text-white py-2 transition">AI</a>
                <a href="#" class="block text-slate-300 hover:text-white py-2 transition">Solutions</a>
                <a href="#" class="block text-slate-300 hover:text-white py-2 transition">Resources</a>
                <a href="#" class="block text-slate-300 hover:text-white py-2 transition">Enterprise</a>
                <a href="#" class="block text-slate-300 hover:text-white py-2 transition">Pricing</a>
                <a href="#" class="block text-slate-300 hover:text-white py-2 transition">Request a demo</a>
                <div class="flex flex-col gap-3 mt-4">
                    <button id="getSpreadBtnMobile" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition font-medium w-full">
                        Get Spread free
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <main class="relative min-h-[90vh] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 opacity-30">
            <svg class="w-full h-full" viewBox="0 0 1200 800" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M 0 200 Q 300 150, 600 180 T 1200 150" stroke="rgb(59, 130, 246)" stroke-width="3" fill="none"/>
                <path d="M 0 400 Q 300 350, 600 380 T 1200 350" stroke="rgb(59, 130, 246)" stroke-width="2" fill="none" opacity="0.6"/>
                <path d="M 0 600 Q 300 550, 600 580 T 1200 550" stroke="rgb(59, 130, 246)" stroke-width="2" fill="none" opacity="0.4"/>
            </svg>
        </div>

        <div class="absolute top-20 left-10 md:left-20 w-12 h-12 bg-yellow-400 rounded-full flex items-center justify-center text-2xl opacity-80 animate-bounce">
            📖
        </div>
        <div class="absolute top-32 left-1/4 w-10 h-10 bg-blue-400 rounded-full flex items-center justify-center opacity-60">
            💜
        </div>
        <div class="absolute top-16 right-1/4 w-12 h-12 bg-orange-400 rounded-full flex items-center justify-center text-lg opacity-80 animate-bounce" style="animation-delay: 0.2s">
            😊
        </div>
        <div class="absolute top-24 right-1/3 w-8 h-8 bg-white rounded-full flex items-center justify-center text-lg opacity-70">
            📧
        </div>
        <div class="absolute top-20 right-10 md:right-20 w-6 h-6 bg-red-500 rounded-full flex items-center justify-center text-white text-xs font-bold opacity-90">
            3
        </div>

        <div class="relative z-10 text-center px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                Meet the<br />night shift.
            </h1>
            
            <p class="text-lg md:text-xl text-slate-300 mb-12 max-w-2xl mx-auto leading-relaxed">
                Notion agents keep work moving 24/7. They capture knowledge, answer questions, and push projects forward—all while you sleep.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <button id="getStartedBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg transition font-semibold text-lg">
                    Get Spread free
                </button>
                <button class="bg-slate-800 hover:bg-slate-700 text-white px-8 py-3 rounded-lg transition font-semibold text-lg border border-slate-700">
                    Request a demo
                </button>
            </div>
        </div>

        <div class="absolute bottom-10 left-10 w-10 h-10 bg-orange-400 rounded-full flex items-center justify-center text-lg opacity-60 animate-bounce" style="animation-delay: 0.4s">
            😊
        </div>
    </main>

    <div id="signupModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-slate-900 rounded-xl shadow-2xl max-w-md w-full p-6 border border-slate-800">
            <h2 class="text-2xl font-bold text-white mb-6">Get Started with Spread</h2>
            
            <form id="signupForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Email</label>
                    <input 
                        type="email" 
                        id="emailInput" 
                        required 
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 transition"
                        placeholder="your@email.com"
                    />
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Username</label>
                    <input 
                        type="text" 
                        id="usernameInput" 
                        onchange=
                        required 
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-700 rounded-lg text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 transition"
                        placeholder="your username"
                    />
                </div>

                <button 
                    type="submit" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition mt-6"
                >
                    Create Account
                </button>
            </form>

            <button 
                onclick="closeSignupModal()" 
                class="absolute top-4 right-4 text-slate-400 hover:text-white transition"
            >
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>

    <script>
        function generateRandomId() {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let result = '';
            for (let i = 0; i < 16; i++) {
                result += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            return result;
        }

        function openSignupModal() {
            document.getElementById('signupModal').classList.remove('hidden');
        }

        function closeSignupModal() {
            document.getElementById('signupModal').classList.add('hidden');
        }

        const getSpreadBtn = document.getElementById('getSpreadBtn');
        const getSpreadBtnMobile = document.getElementById('getSpreadBtnMobile');
        const getStartedBtn = document.getElementById('getStartedBtn');

        if (getSpreadBtn) {
            getSpreadBtn.addEventListener('click', openSignupModal);
        }
        if (getSpreadBtnMobile) {
            getSpreadBtnMobile.addEventListener('click', () => {
                openSignupModal();
                document.getElementById('mobileMenu').classList.add('hidden');
                document.getElementById('mobileMenuBtn').classList.remove('hidden');
                document.getElementById('mobileMenuCloseBtn').classList.add('hidden');
            });
        }
        if (getStartedBtn) {
            getStartedBtn.addEventListener('click', openSignupModal);
        }

        document.getElementById('signupForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const email = document.getElementById('emailInput').value;
            const username = document.getElementById('usernameInput').value;
            
            const userId = generateRandomId();

            const userData = {
                id: userId,
                email: email,
                username: username,
                createdAt: new Date().toISOString()
            };

            localStorage.setItem('user', JSON.stringify(userData));
            localStorage.setItem('userId', userId);

            // Redirect to user page
            window.location.href = `/user/${userId}`;
        });

        // Close modal when clicking outside
        document.getElementById('signupModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeSignupModal();
            }
        });

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenuCloseBtn = document.getElementById('mobileMenuCloseBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.remove('hidden');
            mobileMenuBtn.classList.add('hidden');
            mobileMenuCloseBtn.classList.remove('hidden');
        });

        mobileMenuCloseBtn.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
            mobileMenuBtn.classList.remove('hidden');
            mobileMenuCloseBtn.classList.add('hidden');
        });

        // Close menu when clicking on a link
        const mobileMenuLinks = mobileMenu.querySelectorAll('a');
        mobileMenuLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                mobileMenuBtn.classList.remove('hidden');
                mobileMenuCloseBtn.classList.add('hidden');
            });
        });
    </script>
</body>
</html>
