<!DOCTYPE html>
<html>
<head>
<title>Online Food Order System</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

@keyframes slideInDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
    }
    50% {
        transform: scale(1.05);
    }
}

@keyframes glow {
    0%, 100% {
        box-shadow: 0 0 5px rgba(255, 107, 53, 0.5);
    }
    50% {
        box-shadow: 0 0 20px rgba(255, 107, 53, 0.8);
    }
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

body{
    background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #4facfe 75%, #667eea 100%);
    background-size: 400% 400%;
    animation: gradient 15s ease infinite;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0;
    min-height: 100vh;
    color: #333;
}

@keyframes gradient {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.header{
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    background: linear-gradient(135deg, #ff6b35 0%, #f7931e 33%, #f4a261 66%, #e76f51 100%);
    color: #fff;
    padding: 20px 40px;
    box-shadow: 0 8px 32px rgba(255, 107, 53, 0.3), 0 0 20px rgba(247, 147, 30, 0.2);
    position: relative;
    overflow: hidden;
    animation: slideInDown 0.8s ease-out;
}

.header::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    animation: shimmer 3s infinite;
}

@keyframes shimmer {
    0% { left: -100%; }
    100% { left: 100%; }
}

.header .branding{
    display: flex;
    align-items: center;
    position: relative;
    z-index: 1;
    animation: fadeIn 1s ease-out 0.2s both;
}

.logo{
    height: 70px;
    margin-right: 20px;
    filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
    transition: transform 0.3s ease, filter 0.3s ease;
    animation: pulse 3s ease-in-out infinite;
}

.logo:hover {
    transform: scale(1.1) rotate(5deg);
    filter: drop-shadow(0 6px 12px rgba(0,0,0,0.3));
}

.project-title{
    font-size: 32px;
    font-weight: 900;
    line-height: 1.2;
    color: #fff;
    text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.3);
    letter-spacing: 1px;
}

.group-members{
    font-size: 12px;
    margin-top: 8px;
    color: #fff;
    opacity: 0.95;
    font-weight: 500;
}

.nav-links {
    display: flex;
    gap: 20px;
    position: relative;
    z-index: 1;
    animation: fadeIn 1s ease-out 0.4s both;
}

.nav-links a{
    color: #fff;
    text-decoration: none;
    font-weight: 700;
    padding: 10px 20px;
    border-radius: 25px;
    background: rgba(255, 255, 255, 0.1);
    transition: all 0.3s ease;
    border: 2px solid rgba(255, 255, 255, 0.3);
    position: relative;
    overflow: hidden;
}

.nav-links a::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.2);
    transition: left 0.3s ease;
}

.nav-links a:hover{
    background: rgba(255, 255, 255, 0.25);
    border-color: #fff;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
    transform: translateY(-2px);
}

.container{
    background: rgba(255, 255, 255, 0.95);
    padding: 40px;
    max-width: 1000px;
    margin: 40px auto;
    border-radius: 20px;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
    backdrop-filter: blur(10px);
    animation: slideInUp 0.8s ease-out;
    border: 1px solid rgba(255, 255, 255, 0.5);
}

h2 {
    color: #ff6b35;
    font-size: 28px;
    margin-bottom: 20px;
    text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.05);
}

h3 {
    color: #764ba2;
    font-size: 20px;
    margin-top: 30px;
    margin-bottom: 15px;
    border-left: 4px solid #ff6b35;
    padding-left: 15px;
}

p {
    line-height: 1.6;
    color: #555;
}

/* Form styling */
input[type="text"], input[type="number"], input[type="date"], input[type="email"], select, textarea {
    width: 100%;
    padding: 12px 15px;
    margin: 8px 0 15px 0;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-family: inherit;
    font-size: 15px;
    transition: all 0.3s ease;
    background-color: #f9f9f9;
}

input[type="text"]:focus, input[type="number"]:focus, input[type="date"]:focus, input[type="email"]:focus, select:focus, textarea:focus {
    outline: none;
    border-color: #ff6b35;
    background-color: #fff;
    box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1);
    transform: translateY(-2px);
}

input[type="submit"], button {
    background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%);
    color: white;
    padding: 12px 30px;
    border: none;
    border-radius: 25px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(255, 107, 53, 0.3);
    text-transform: uppercase;
    letter-spacing: 1px;
}

input[type="submit"]:hover, button:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(255, 107, 53, 0.4);
}

input[type="submit"]:active, button:active {
    transform: translateY(-1px);
}

label {
    display: inline-block;
    margin: 10px 0;
    font-weight: 600;
    color: #333;
}

input[type="checkbox"] {
    margin-right: 8px;
    width: 18px;
    height: 18px;
    cursor: pointer;
}

/* Table styling */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

table th {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: #fff;
    padding: 16px 12px;
    text-align: left;
    font-weight: 700;
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: 0.5px;
}

table td {
    padding: 14px 12px;
    border-bottom: 1px solid #f0f0f0;
    transition: all 0.2s ease;
}

table tr {
    transition: all 0.2s ease;
}

table tr:hover {
    background-color: #fff3f0;
    box-shadow: inset 0 0 15px rgba(255, 107, 53, 0.1);
}

table tr:nth-child(even) {
    background: #f8f9ff;
}

table tr:nth-child(even):hover {
    background: #fff3f0;
}

a.action-link {
    color: #ff6b35;
    text-decoration: none;
    font-weight: 700;
    padding: 6px 12px;
    border-radius: 6px;
    transition: all 0.3s ease;
    display: inline-block;
    background: rgba(255, 107, 53, 0.1);
}

a.action-link:hover {
    background: rgba(255, 107, 53, 0.2);
    color: #e85b2a;
    box-shadow: 0 4px 12px rgba(255, 107, 53, 0.2);
    transform: translateY(-2px);
}

/* Success and Error messages */
p[style*="color:green"] {
    background: #d4edda;
    border: 2px solid #28a745;
    color: #155724;
    padding: 15px;
    border-radius: 8px;
    animation: slideInUp 0.5s ease-out;
}

p[style*="color:red"] {
    background: #f8d7da;
    border: 2px solid #dc3545;
    color: #721c24;
    padding: 15px;
    border-radius: 8px;
    animation: slideInUp 0.5s ease-out;
}

/* Info boxes */
div[style*="border:1px solid"] {
    border-radius: 12px !important;
    background: linear-gradient(135deg, #f9f9ff 0%, #fff9f3 100%) !important;
    border: 2px solid #e0d5ff !important;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.1) !important;
}

/* Responsive */
@media (max-width: 768px) {
    .header {
        flex-direction: column;
        text-align: center;
        padding: 20px;
    }
    
    .header .branding {
        flex-direction: column;
        margin-bottom: 20px;
    }
    
    .logo {
        margin-right: 0;
    }
    
    .project-title {
        font-size: 24px;
    }
    
    .nav-links {
        flex-direction: column;
        gap: 10px;
    }
    
    .container {
        padding: 20px;
        margin: 20px;
    }
}
</style>
</head>

<body>
<div class="header">
    <div class="branding">
        <img src="logo.png" class="logo" alt="Logo">
        <div>
            <div class="project-title">🍽️ Online Food Order System</div>
            <div class="group-members">
                <strong>🚀 Next Gen Food Ordering Platform</strong><br>
                <span>⭐ Premium Quality | 🚀 Fast Delivery | 💎 Best Prices</span>
            </div>
        </div>
    </div>
    <nav class="nav-links">
        <a href="index.php">🏠 Home</a>
        <a href="add.php">➕ Add Item</a>
    </nav>
</div>
<div class="container">
