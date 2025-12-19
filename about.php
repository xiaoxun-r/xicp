<!DOCTYPE html>
<html lang="zh-CN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<meta name="description" content="XICP备案中心 - 关于X备">
<meta name="keywords" content="ICP备案,网站备案,XICP备案,关于X备">
<meta name="author" content="XICP备案中心">
<meta name="robots" content="index, follow">
<title>XICP备案中心 - 关于X备</title>
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,'Helvetica Neue',Arial,sans-serif;background:linear-gradient(135deg,#f8fafc 0%,#e2e8f0 100%);min-height:100vh;color:#1a202c;position:relative;overflow-x:hidden;line-height:1.6;}
.glass{background:rgba(255,255,255,0.15);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,0.2);border-radius:16px;}
.glass-dark{background:rgba(255,255,255,0.1);backdrop-filter:blur(25px);-webkit-backdrop-filter:blur(25px);border:1px solid rgba(255,255,255,0.15);border-radius:12px;}
.header{position:fixed;top:0;left:0;right:0;height:64px;background:rgba(255,255,255,0.1);backdrop-filter:blur(25px);-webkit-backdrop-filter:blur(25px);border-bottom:1px solid rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:space-between;padding:0 24px;z-index:1000;box-shadow:0 1px 20px rgba(0,0,0,0.04);}
.logo{display:flex;align-items:center;gap:12px;font-size:20px;font-weight:700;color:#1a202c;text-decoration:none;}
.logo:hover{color:#4299e1;}
.logo-icon{width:32px;height:32px;background:rgba(255,255,255,0.2);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;color:#4299e1;overflow:hidden;}
.logo-icon img{width:100%;height:100%;object-fit:cover;}
.header-right{display:flex;align-items:center;gap:16px;}
.hamburger{display:flex;flex-direction:column;gap:3px;cursor:pointer;padding:8px;border-radius:10px;transition:all 0.2s ease;position:relative;z-index:1002;}
.hamburger:hover{background:rgba(255,255,255,0.1);}
.hamburger span{width:20px;height:2px;background:#1a202c;border-radius:1px;transition:all 0.3s cubic-bezier(0.4,0,0.2,1);}
.sidebar{position:fixed;top:0;right:-25vw;width:25vw;height:100vh;background:rgba(255,255,255,0.95);backdrop-filter:blur(25px);-webkit-backdrop-filter:blur(25px);border-left:1px solid rgba(255,255,255,0.2);z-index:2000;padding:80px 24px 20px;transition:right 0.4s cubic-bezier(0.4,0,0.2,1);box-shadow:-8px 0 32px rgba(0,0,0,0.1);overflow-y:auto;display:flex;flex-direction:column;}
.sidebar.open{right:0;}
.sidebar-header{position:absolute;top:0;left:0;right:0;height:64px;display:flex;align-items:center;padding:0 20px;}
.sidebar-header-info{display:flex;align-items:center;gap:12px;font-size:16px;font-weight:600;color:#1a202c;}
.sidebar-header-icon{width:24px;height:24px;border-radius:6px;overflow:hidden;}
.sidebar-header-icon img{width:100%;height:100%;object-fit:cover;}
.sidebar-close{position:absolute;top:16px;right:16px;width:32px;height:32px;border:none;background:rgba(255,255,255,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:18px;color:#1a202c;transition:all 0.2s ease;}
.sidebar-close:hover{background:rgba(255,255,255,0.2);}
.sidebar-menu{list-style:none;flex:1;}
.sidebar-menu li{margin-bottom:4px;}
.sidebar-menu a{display:flex;align-items:center;gap:12px;color:#1a202c;text-decoration:none;padding:16px 20px;border-radius:12px;transition:all 0.2s ease;font-size:16px;font-weight:500;}
.sidebar-menu a:hover{background:rgba(255,255,255,0.1);transform:translateX(8px);color:#4299e1;}
.sidebar-menu i{font-size:18px;width:20px;text-align:center;}
.sidebar-footer{border-top:1px solid rgba(226,232,240,0.8);padding-top:20px;margin-top:auto;text-align:center;}
.sidebar-footer-info{font-size:14px;color:#718096;line-height:1.5;}
.sidebar-footer-timer{font-size:13px;color:#718096;margin-bottom:8px;}
.sidebar-footer-copyright{font-size:12px;color:#718096;}
.overlay{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.3);z-index:1500;opacity:0;visibility:hidden;transition:all 0.3s ease;backdrop-filter:blur(2px);}
.overlay.show{opacity:1;visibility:visible;}
.main-container{display:flex;flex-direction:column;align-items:center;justify-content:flex-start;min-height:100vh;padding:80px 20px 40px;text-align:center;}
.about-container{width:100%;max-width:800px;margin-bottom:32px;}
.about-title{font-size:32px;font-weight:700;color:#1a202c;margin-bottom:12px;text-shadow:0 2px 8px rgba(0,0,0,0.04);}
.about-subtitle{color:#718096;font-size:16px;margin-bottom:40px;line-height:1.5;}
.about-card{background:rgba(255,255,255,0.9);border-radius:16px;padding:32px;box-shadow:0 8px 32px rgba(0,0,0,0.08);border:1px solid rgba(226,232,240,0.8);margin-bottom:24px;text-align:left;}
.section-title{font-size:24px;font-weight:600;color:#1a202c;margin-bottom:20px;display:flex;align-items:center;gap:8px;}
.section-title i{color:#4299e1;}
.about-content{line-height:1.7;color:#4a5568;}
.about-content p{margin-bottom:16px;}
.feature-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;margin:24px 0;}
.feature-item{display:flex;align-items:flex-start;gap:16px;padding:20px;background:rgba(255,255,255,0.5);border-radius:12px;border:1px solid rgba(226,232,240,0.8);}
.feature-icon{width:48px;height:48px;background:rgba(66,153,225,0.1);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;color:#4299e1;flex-shrink:0;}
.feature-text{flex:1;}
.feature-title{font-size:16px;font-weight:600;color:#1a202c;margin-bottom:4px;}
.feature-desc{font-size:14px;color:#718096;line-height:1.5;}
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:16px;margin:24px 0;}
.stat-item{text-align:center;padding:20px;background:rgba(255,255,255,0.5);border-radius:12px;border:1px solid rgba(226,232,240,0.8);}
.stat-number{font-size:32px;font-weight:700;color:#4299e1;margin-bottom:4px;}
.stat-label{font-size:14px;color:#718096;}
.contact-info{display:flex;flex-direction:column;gap:12px;margin-top:20px;}
.contact-item{display:flex;align-items:center;gap:12px;padding:12px 16px;background:rgba(255,255,255,0.5);border-radius:8px;border:1px solid rgba(226,232,240,0.8);}
.contact-item i{font-size:18px;color:#4299e1;width:20px;}
.fade-in{animation:fadeIn 0.4s ease-out;}
@keyframes fadeIn{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}
@media(max-width:768px){
.header{padding:0 16px;}
.logo{font-size:18px;}
.about-title{font-size:28px;}
.about-subtitle{font-size:14px;}
.sidebar{width:80%;right:-80%;padding:80px 20px 20px;}
.about-card{padding:24px;}
.feature-grid{grid-template-columns:1fr;}
.stats-grid{grid-template-columns:repeat(2,1fr);}
.main-container{padding:80px 16px 40px;}
}
@media(max-width:480px){
.about-title{font-size:24px;}
.stats-grid{grid-template-columns:1fr;}
.feature-item{padding:16px;}
.stat-item{padding:16px;}
}
</style>
</head>
<body>
<header class="header">
<a href="http://xiaoxun.my/icp/" class="logo">
<div class="logo-icon">
<img src="http://xiaoxun.my/favicon.ico" alt="XICP备案中心图标" onerror="this.src='http://xiaoxun.my/favicon.ico'">
</div>
<span>XICP备案中心</span>
</a>
<div class="header-right">
<div class="hamburger" onclick="toggleSidebar()">
<span></span>
<span></span>
<span></span>
</div>
</div>
</header>
<nav class="sidebar" id="sidebar">
<div class="sidebar-header">
<div class="sidebar-header-info">
<div class="sidebar-header-icon">
<img src="http://xiaoxun.my/favicon.ico" alt="网站图标" onerror="this.src='http://xiaoxun.my/favicon.ico'">
</div>
<span>XICP备案中心</span>
</div>
<button class="sidebar-close" onclick="closeSidebar()"><i class="ri-close-line"></i></button>
</div>
<ul class="sidebar-menu">
<li>
<a href="?action=search">
<i class="ri-search-line"></i>
<span>备案查询</span>
</a>
</li>
<li>
<a href="?action=home">
<i class="ri-home-4-line"></i>
<span>查看主页</span>
</a>
</li>
<li>
<a href="?action=join">
<i class="ri-add-circle-line"></i>
<span>加入X备</span>
</a>
</li>
<li>
<a href="?action=travel">
<i class="ri-time-line"></i>
<span>时空旅行</span>
</a>
</li>
</ul>
<div class="sidebar-footer">
<div class="sidebar-footer-info">
<div class="sidebar-footer-timer" id="timerDisplay">XICP备案中心已陪伴您0天0时0分0秒</div>
<div class="sidebar-footer-copyright">&copy; 2025 XICP备案中心 版权所有</div>
</div>
</div>
</nav>
<div class="overlay" id="overlay" onclick="closeSidebar()"></div>
<main class="main-container">
<div class="about-container fade-in">
<h1 class="about-title">关于XICP备案中心</h1>
<p class="about-subtitle">致力于为个人网站提供便捷、规范的备案服务</p>

<div class="about-card">
<h2 class="section-title"><i class="ri-information-line"></i>平台简介</h2>
<div class="about-content">
<p>XICP备案中心是一个专为个人网站设计的备案服务平台，我们致力于为个人站长提供简单、快捷、规范的网站备案服务。通过我们的平台，您可以轻松完成网站备案，获得专属的备案号，让您的网站更加正规可信。</p>
<p>我们相信每个网站都值得被认真对待，无论规模大小。XICP备案中心旨在为个人网站提供一个展示和认证的平台，帮助网站建立信任，提升用户体验。</p>
</div>
</div>

<div class="about-card">
<h2 class="section-title"><i class="ri-star-line"></i>我们的特色</h2>
<div class="feature-grid">
<div class="feature-item">
<div class="feature-icon">
<i class="ri-shield-check-line"></i>
</div>
<div class="feature-text">
<div class="feature-title">安全可靠</div>
<div class="feature-desc">严格的审核机制，确保备案网站内容合规合法</div>
</div>
</div>
<div class="feature-item">
<div class="feature-icon">
<i class="ri-rocket-line"></i>
</div>
<div class="feature-text">
<div class="feature-title">快速便捷</div>
<div class="feature-desc">简化的备案流程，快速完成备案申请</div>
</div>
</div>
<div class="feature-item">
<div class="feature-icon">
<i class="ri-user-heart-line"></i>
</div>
<div class="feature-text">
<div class="feature-title">个人友好</div>
<div class="feature-desc">专为个人网站设计，理解个人站长的需求</div>
</div>
</div>
<div class="feature-item">
<div class="feature-icon">
<i class="ri-global-line"></i>
</div>
<div class="feature-text">
<div class="feature-title">开放透明</div>
<div class="feature-desc">备案信息公开可查，建立网站信任体系</div>
</div>
</div>
</div>
</div>

<div class="about-card">
<h2 class="section-title"><i class="ri-bar-chart-box-line"></i>平台数据</h2>
<div class="stats-grid">
<div class="stat-item">
<div class="stat-number" id="siteCount">0</div>
<div class="stat-label">已备案网站</div>
</div>
<div class="stat-item">
<div class="stat-number" id="userCount">0</div>
<div class="stat-label">服务用户</div>
</div>
<div class="stat-item">
<div class="stat-number">99.9%</div>
<div class="stat-label">服务可用性</div>
</div>
<div class="stat-item">
<div class="stat-number">7×24</div>
<div class="stat-label">小时服务</div>
</div>
</div>
</div>

<div class="about-card">
<h2 class="section-title"><i class="ri-lightbulb-line"></i>我们的使命</h2>
<div class="about-content">
<p>我们的使命是建立一个可信赖的个人网站备案生态系统，通过规范的备案流程和透明的信息展示，帮助个人网站建立公信力，促进互联网环境的健康发展。</p>
<p>我们坚信，每一个有价值的网站都应该得到认可和保护。XICP备案中心不仅提供备案服务，更致力于构建一个连接网站与用户的信任桥梁。</p>
</div>
</div>

<div class="about-card">
<h2 class="section-title"><i class="ri-customer-service-2-line"></i>联系我们</h2>
<div class="about-content">
<p>如果您有任何问题或建议，欢迎通过以下方式联系我们：</p>
<div class="contact-info">
<div class="contact-item">
<i class="ri-mail-line"></i>
<span>邮箱：xunchadan@163.com</span>
</div>
<div class="contact-item">
<i class="ri-global-line"></i>
<span>官网：http://xiaoxun.my/icp/</span>
</div>
<div class="contact-item">
<i class="ri-time-line"></i>
<span>服务时间：7×24小时</span>
</div>
</div>
</div>
</div>
</div>
</main>

<script>
let selectedNumber='';
const startDate=new Date('2025-11-08T09:00:00');

function updateTimer(){
    const now=new Date();
    const diff=now-startDate;
    const days=Math.floor(diff/(1000*60*60*24));
    const hours=Math.floor((diff%(1000*60*60*24))/(1000*60*60));
    const minutes=Math.floor((diff%(1000*60*60))/(1000*60));
    const seconds=Math.floor((diff%(1000*60))/1000);
    const timerDisplay=document.getElementById('timerDisplay');
    if(timerDisplay){
        timerDisplay.textContent=`XICP备案中心已陪伴您${days}天${hours}时${minutes}分${seconds}秒`;
    }
}

function toggleSidebar(){
    const sidebar=document.getElementById('sidebar');
    const overlay=document.getElementById('overlay');
    sidebar.classList.toggle('open');
    overlay.classList.toggle('show');
}

function closeSidebar(){
    const sidebar=document.getElementById('sidebar');
    const overlay=document.getElementById('overlay');
    sidebar.classList.remove('open');
    overlay.classList.remove('show');
}

// 数字动画效果
function animateNumber(element, target, duration = 2000) {
    let start = 0;
    const increment = target / (duration / 16);
    const timer = setInterval(() => {
        start += increment;
        if (start >= target) {
            element.textContent = target;
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(start);
        }
    }, 16);
}

document.addEventListener('DOMContentLoaded', function() {
    // 启动计时器
    setInterval(updateTimer, 1000);
    updateTimer();
    
    // 数字动画
    setTimeout(() => {
        const siteCount = document.getElementById('siteCount');
        const userCount = document.getElementById('userCount');
        if (siteCount) animateNumber(siteCount, 5);
        if (userCount) animateNumber(userCount, 10);
    }, 500);
});
</script>
</body>
</html>