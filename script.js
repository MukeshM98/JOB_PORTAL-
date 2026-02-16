// ============================================
// JobPortal - Enhanced JavaScript
// ============================================

// Sample Data with enhanced structure
let jobs = [
    { 
        id: 1,
        title: "Senior Frontend Developer", 
        company: "TechCorp",
        location: "Chennai", 
        type: "Full-Time", 
        experience: "Senior",
        salary: { min: 1200000, max: 2000000 },
        desc: "Looking for an experienced React developer to join our team. Build scalable web applications with modern technologies.",
        skills: ["React", "TypeScript", "Node.js", "GraphQL"],
        urgent: false,
        featured: true,
        postedDate: new Date(2026, 1, 14)
    },
    { 
        id: 2,
        title: "Backend Developer", 
        company: "DataFlow Inc",
        location: "Bangalore", 
        type: "Part-Time", 
        experience: "Mid",
        salary: { min: 800000, max: 1400000 },
        desc: "Node.js experience needed for building RESTful APIs and microservices architecture.",
        skills: ["Node.js", "MongoDB", "AWS", "Docker"],
        urgent: true,
        featured: false,
        postedDate: new Date(2026, 1, 15)
    },
    { 
        id: 3,
        title: "UI/UX Design Intern", 
        company: "Creative Studio",
        location: "Remote", 
        type: "Internship",
        experience: "Entry",
        salary: { min: 300000, max: 500000 },
        desc: "Figma & research skills required. Great opportunity to learn from industry experts.",
        skills: ["Figma", "Adobe XD", "User Research", "Prototyping"],
        urgent: false,
        featured: false,
        postedDate: new Date(2026, 1, 16)
    },
    { 
        id: 4,
        title: "Full Stack Developer", 
        company: "StartupXYZ",
        location: "Mumbai", 
        type: "Full-Time",
        experience: "Mid",
        salary: { min: 1000000, max: 1800000 },
        desc: "Join our fast-growing startup! Work with cutting-edge technologies and shape the future of fintech.",
        skills: ["React", "Python", "PostgreSQL", "Redis"],
        urgent: true,
        featured: true,
        postedDate: new Date(2026, 1, 13)
    },
    { 
        id: 5,
        title: "DevOps Engineer", 
        company: "CloudNine",
        location: "Hyderabad", 
        type: "Contract",
        experience: "Senior",
        salary: { min: 1500000, max: 2500000 },
        desc: "Expert in CI/CD pipelines, Kubernetes, and cloud infrastructure management.",
        skills: ["Kubernetes", "Jenkins", "Terraform", "AWS"],
        urgent: false,
        featured: false,
        postedDate: new Date(2026, 1, 12)
    }
];

let savedJobs = JSON.parse(localStorage.getItem('savedJobs') || '[]');
let currentJobSkills = [];
let currentView = 'grid';

// ============================================
// Initialization
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    // Hide loader after page load
    setTimeout(() => {
        const loader = document.getElementById('loader');
        if (loader) {
            loader.classList.add('hidden');
        }
    }, 1500);
    
    // Initialize particles
    createParticles();
    
    // Initialize cursor glow
    initCursorGlow();
    
    // Initialize reveal animations
    initRevealAnimations();
    
    // Initialize counters
    initCounters();
    
    // Update nav active state
    updateNavActiveState('home');
    
    // Render jobs
    renderJobs(jobs);
    
    // Update saved jobs count
    updateSavedJobsUI();
    
    // Scroll to top button
    initScrollToTop();
    
    // Show newsletter popup after 10 seconds
    setTimeout(() => {
        const popup = document.getElementById('newsletterPopup');
        if (popup && !localStorage.getItem('newsletterDismissed')) {
            popup.style.display = 'flex';
        }
    }, 10000);
});

// ============================================
// Particles Animation
// ============================================
function createParticles() {
    const container = document.getElementById('particles-container');
    if (!container) return;
    
    for (let i = 0; i < 50; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        particle.style.left = Math.random() * 100 + '%';
        particle.style.animationDelay = Math.random() * 15 + 's';
        particle.style.animationDuration = (15 + Math.random() * 10) + 's';
        container.appendChild(particle);
    }
}

// ============================================
// Cursor Glow Effect
// ============================================
function initCursorGlow() {
    const glow = document.querySelector('.cursor-glow');
    if (!glow) return;
    
    document.addEventListener('mousemove', (e) => {
        glow.style.left = e.clientX + 'px';
        glow.style.top = e.clientY + 'px';
    });
}

// ============================================
// Reveal Animations on Scroll
// ============================================
function initRevealAnimations() {
    const reveals = document.querySelectorAll('.reveal-up, .reveal-left, .reveal-right');
    
    const revealOnScroll = () => {
        reveals.forEach(el => {
            const windowHeight = window.innerHeight;
            const elementTop = el.getBoundingClientRect().top;
            const revealPoint = 150;
            
            if (elementTop < windowHeight - revealPoint) {
                el.classList.add('active');
            }
        });
    };
    
    window.addEventListener('scroll', revealOnScroll);
    revealOnScroll(); // Initial check
}

// ============================================
// Counter Animation
// ============================================
function initCounters() {
    const counters = document.querySelectorAll('.counter');
    
    const animateCounter = (counter) => {
        const target = parseInt(counter.getAttribute('data-target'));
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        
        const updateCounter = () => {
            current += step;
            if (current < target) {
                counter.textContent = formatNumber(Math.floor(current));
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = formatNumber(target);
            }
        };
        
        updateCounter();
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
                entry.target.classList.add('counted');
                animateCounter(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    counters.forEach(counter => observer.observe(counter));
}

function formatNumber(num) {
    if (num >= 1000) {
        return (num / 1000).toFixed(num >= 10000 ? 0 : 1) + 'K';
    }
    return num.toString();
}

// ============================================
// Page Navigation
// ============================================
function showPage(id) {
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    document.getElementById(id).classList.add('active');
    
    updateNavActiveState(id);
    
    // Re-trigger reveal animations
    setTimeout(() => {
        const reveals = document.querySelectorAll(`#${id} .reveal-up, #${id} .reveal-left, #${id} .reveal-right`);
        reveals.forEach(el => el.classList.add('active'));
    }, 100);
    
    // Scroll to top
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function updateNavActiveState(pageId) {
    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('data-page') === pageId) {
            link.classList.add('active');
        }
    });
}

// ============================================
// Responsive Menu
// ============================================
function toggleMenu() {
    const nav = document.getElementById('nav');
    nav.classList.toggle('active');
}

document.querySelectorAll('nav a').forEach(link => {
    link.addEventListener('click', function() {
        const nav = document.getElementById('nav');
        nav.classList.remove('active');
    });
});

// ============================================
// Theme Toggle
// ============================================
function toggleTheme() {
    const body = document.body;
    const currentTheme = body.getAttribute('data-theme');
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
    
    body.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    
    const icon = document.querySelector('.theme-toggle i');
    icon.className = newTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
}

// Load saved theme
(function() {
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme) {
        document.body.setAttribute('data-theme', savedTheme);
        const icon = document.querySelector('.theme-toggle i');
        if (icon) {
            icon.className = savedTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
        }
    }
})();

// ============================================
// Job Rendering
// ============================================
function renderJobs(jobList) {
    const container = document.getElementById('jobList');
    if (!container) return;
    
    // Update job count
    const jobCountEl = document.getElementById('jobCount');
    if (jobCountEl) {
        jobCountEl.textContent = `${jobList.length} job${jobList.length !== 1 ? 's' : ''} found`;
    }
    
    if (jobList.length === 0) {
        container.innerHTML = `
            <div class="no-jobs">
                <i class="fas fa-search" style="font-size: 3rem; opacity: 0.5; margin-bottom: 1rem;"></i>
                <h3>No jobs found</h3>
                <p>Try adjusting your filters or search terms</p>
            </div>
        `;
        return;
    }
    
    container.className = `job-list ${currentView}-view`;
    
    container.innerHTML = jobList.map(job => {
        const isSaved = savedJobs.includes(job.id);
        const daysAgo = Math.floor((new Date() - job.postedDate) / (1000 * 60 * 60 * 24));
        const timeLabel = daysAgo === 0 ? 'Today' : daysAgo === 1 ? 'Yesterday' : `${daysAgo} days ago`;
        
        return `
            <div class="job-card ${currentView === 'list' ? 'list' : ''}" data-id="${job.id}">
                ${job.featured ? '<div class="job-badge featured">Featured</div>' : ''}
                ${job.urgent ? '<div class="job-badge urgent">Urgent</div>' : ''}
                
                <div class="job-card-header">
                    <div class="company-logo">${job.company.charAt(0)}</div>
                    <div class="company-info">
                        <h4>${job.company}</h4>
                        <span class="posted-time"><i class="far fa-clock"></i> ${timeLabel}</span>
                    </div>
                    <button class="save-btn ${isSaved ? 'saved' : ''}" onclick="toggleSaveJob(${job.id})" title="${isSaved ? 'Remove from saved' : 'Save job'}">
                        <i class="fa${isSaved ? 's' : 'r'} fa-bookmark"></i>
                    </button>
                </div>
                
                <h3 class="job-title">${job.title}</h3>
                
                <div class="job-meta">
                    <span><i class="fas fa-map-marker-alt"></i> ${job.location}</span>
                    <span><i class="fas fa-briefcase"></i> ${job.type}</span>
                    <span><i class="fas fa-chart-line"></i> ${job.experience}</span>
                </div>
                
                <div class="job-salary">
                    <i class="fas fa-rupee-sign"></i>
                    ${formatSalary(job.salary.min)} - ${formatSalary(job.salary.max)} / year
                </div>
                
                <p class="job-desc">${job.desc}</p>
                
                <div class="job-skills">
                    ${job.skills.map(skill => `<span class="skill-tag">${skill}</span>`).join('')}
                </div>
                
                <div class="job-footer">
                    <button class="btn btn-primary btn-sm" onclick="applyJob(${job.id})">
                        <i class="fas fa-paper-plane"></i> Apply Now
                    </button>
                    <button class="btn btn-secondary btn-sm" onclick="viewJobDetails(${job.id})">
                        <i class="fas fa-eye"></i> View Details
                    </button>
                </div>
            </div>
        `;
    }).join('');
}

function formatSalary(amount) {
    if (amount >= 100000) {
        return (amount / 100000).toFixed(amount % 100000 === 0 ? 0 : 1) + 'L';
    }
    return amount.toLocaleString('en-IN');
}

// ============================================
// Job Actions
// ============================================
function toggleSaveJob(jobId) {
    const index = savedJobs.indexOf(jobId);
    if (index > -1) {
        savedJobs.splice(index, 1);
        showToast('Job removed from saved', 'info');
    } else {
        savedJobs.push(jobId);
        showToast('Job saved successfully!', 'success');
    }
    localStorage.setItem('savedJobs', JSON.stringify(savedJobs));
    updateSavedJobsUI();
    renderJobs(getFilteredJobs());
}

function updateSavedJobsUI() {
    const badge = document.querySelector('.saved-jobs-badge');
    if (badge) {
        badge.textContent = savedJobs.length;
        badge.style.display = savedJobs.length > 0 ? 'flex' : 'none';
    }
}

function showSavedJobs() {
    const savedJobsList = jobs.filter(job => savedJobs.includes(job.id));
    if (savedJobsList.length === 0) {
        showToast('No saved jobs yet!', 'info');
        return;
    }
    renderJobs(savedJobsList);
    showToast(`Showing ${savedJobsList.length} saved job${savedJobsList.length > 1 ? 's' : ''}`, 'success');
}

function applyJob(jobId) {
    const job = jobs.find(j => j.id === jobId);
    if (job) {
        showToast(`Application submitted for ${job.title}!`, 'success');
    }
}

function viewJobDetails(jobId) {
    const job = jobs.find(j => j.id === jobId);
    if (job) {
        showToast(`Opening details for ${job.title}`, 'info');
    }
}

// ============================================
// Filtering and Search
// ============================================
function getFilteredJobs() {
    let filtered = [...jobs];
    
    const searchInput = document.getElementById('jobSearchInput');
    const locationFilter = document.getElementById('locationFilter');
    const typeFilter = document.getElementById('typeFilter');
    const experienceFilter = document.getElementById('experienceFilter');
    const sortBy = document.getElementById('sortFilter');
    
    // Search filter
    if (searchInput && searchInput.value) {
        const searchTerm = searchInput.value.toLowerCase();
        filtered = filtered.filter(job => 
            job.title.toLowerCase().includes(searchTerm) ||
            job.company.toLowerCase().includes(searchTerm) ||
            job.desc.toLowerCase().includes(searchTerm) ||
            job.skills.some(s => s.toLowerCase().includes(searchTerm))
        );
    }
    
    // Location filter
    if (locationFilter && locationFilter.value) {
        filtered = filtered.filter(job => job.location === locationFilter.value);
    }
    
    // Type filter
    if (typeFilter && typeFilter.value) {
        filtered = filtered.filter(job => job.type === typeFilter.value);
    }
    
    // Experience filter
    if (experienceFilter && experienceFilter.value) {
        filtered = filtered.filter(job => job.experience === experienceFilter.value);
    }
    
    // Sorting
    if (sortBy && sortBy.value) {
        switch (sortBy.value) {
            case 'newest':
                filtered.sort((a, b) => b.postedDate - a.postedDate);
                break;
            case 'oldest':
                filtered.sort((a, b) => a.postedDate - b.postedDate);
                break;
            case 'salary-high':
                filtered.sort((a, b) => b.salary.max - a.salary.max);
                break;
            case 'salary-low':
                filtered.sort((a, b) => a.salary.min - b.salary.min);
                break;
        }
    }
    
    return filtered;
}

function searchJobs() {
    renderJobs(getFilteredJobs());
}

function filterJobs() {
    renderJobs(getFilteredJobs());
}

function sortJobs() {
    renderJobs(getFilteredJobs());
}

function resetFilters() {
    document.getElementById('jobSearchInput').value = '';
    document.getElementById('locationFilter').value = '';
    document.getElementById('typeFilter').value = '';
    document.getElementById('experienceFilter').value = '';
    document.getElementById('sortFilter').value = 'newest';
    renderJobs(jobs);
    showToast('Filters reset', 'info');
}

// ============================================
// Hero Search
// ============================================
function handleHeroSearch(event) {
    if (event.key === 'Enter') {
        performHeroSearch();
    }
}

function performHeroSearch() {
    const searchInput = document.getElementById('heroSearch');
    
    showPage('jobs');
    
    // Set search values in jobs section
    const jobSearchInput = document.getElementById('jobSearchInput');
    if (jobSearchInput && searchInput) {
        jobSearchInput.value = searchInput.value;
    }
    
    searchJobs();
}

function searchTag(tag) {
    showPage('jobs');
    const searchInput = document.getElementById('jobSearchInput');
    if (searchInput) {
        searchInput.value = tag;
    }
    searchJobs();
    showToast(`Searching for "${tag}" jobs`, 'info');
}

// ============================================
// View Toggle
// ============================================
function setView(view) {
    currentView = view;
    
    document.querySelectorAll('.view-toggle button').forEach(btn => {
        btn.classList.remove('active');
        if (btn.querySelector(`.fa-${view === 'grid' ? 'th-large' : 'list'}`)) {
            btn.classList.add('active');
        }
    });
    
    renderJobs(getFilteredJobs());
}

// ============================================
// Post Job Form
// ============================================
function addSkill(event) {
    if (event.key === 'Enter' && event.target.value.trim()) {
        event.preventDefault();
        const skill = event.target.value.trim();
        
        if (!currentJobSkills.includes(skill)) {
            currentJobSkills.push(skill);
            renderSkillTags();
        }
        
        event.target.value = '';
    }
}

function removeSkill(skill) {
    currentJobSkills = currentJobSkills.filter(s => s !== skill);
    renderSkillTags();
}

function renderSkillTags() {
    const container = document.getElementById('skillsTags');
    if (!container) return;
    
    container.innerHTML = currentJobSkills.map(skill => `
        <span class="skill-tag">
            ${skill}
            <button type="button" onclick="removeSkill('${skill}')">&times;</button>
        </span>
    `).join('');
}

function postJob(event) {
    event.preventDefault();
    
    const newJob = {
        id: jobs.length + 1,
        title: document.getElementById('jobTitle').value,
        company: document.getElementById('companyName').value,
        location: document.getElementById('jobLocation').value,
        type: document.getElementById('jobType').value,
        experience: document.getElementById('experienceLevel').value || 'Mid',
        salary: {
            min: parseInt(document.getElementById('salaryMin').value) || 500000,
            max: parseInt(document.getElementById('salaryMax').value) || 1000000
        },
        desc: document.getElementById('jobDesc').value,
        skills: [...currentJobSkills],
        urgent: document.getElementById('urgentHiring').checked || false,
        featured: document.getElementById('featuredJob').checked || false,
        postedDate: new Date()
    };
    
    jobs.unshift(newJob);
    event.target.reset();
    currentJobSkills = [];
    renderSkillTags();
    
    showToast('Job posted successfully!', 'success');
    showPage('jobs');
    renderJobs(jobs);
}

// ============================================
// Authentication
// ============================================
function switchAuthTab(tab) {
    const tabs = document.querySelectorAll('.auth-tab');
    const forms = document.querySelectorAll('.auth-form');
    
    tabs.forEach(t => t.classList.remove('active'));
    forms.forEach(f => f.classList.remove('active'));
    
    document.querySelector(`.auth-tab[onclick="switchAuthTab('${tab}')"]`).classList.add('active');
    document.getElementById(`${tab}Form`).classList.add('active');
}

function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const icon = input.nextElementSibling.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}

function checkStrength(password) {
    const strengthFill = document.querySelector('.strength-fill');
    const strengthText = document.querySelector('.strength-text');
    if (!strengthFill || !strengthText) return;
    
    let strength = 0;
    let label = 'Weak';
    let color = '#ef4444';
    
    if (password.length >= 8) strength++;
    if (password.match(/[a-z]/)) strength++;
    if (password.match(/[A-Z]/)) strength++;
    if (password.match(/[0-9]/)) strength++;
    if (password.match(/[^a-zA-Z0-9]/)) strength++;
    
    if (strength >= 4) {
        label = 'Strong';
        color = '#10b981';
    } else if (strength >= 3) {
        label = 'Medium';
        color = '#f59e0b';
    }
    
    strengthFill.style.width = (strength * 20) + '%';
    strengthFill.style.background = color;
    strengthText.textContent = label;
    strengthText.style.color = color;
}

function login(event) {
    event.preventDefault();
    showToast('Login successful! Welcome back.', 'success');
    showPage('home');
}

function register(event) {
    event.preventDefault();
    showToast('Registration successful! Please check your email.', 'success');
    switchAuthTab('signin');
}

function socialLogin(provider) {
    showToast(`Connecting to ${provider}...`, 'info');
    setTimeout(() => {
        showToast(`Logged in with ${provider}!`, 'success');
        showPage('home');
    }, 1500);
}

// ============================================
// FAQ Accordion
// ============================================
function toggleFaq(element) {
    const item = element.parentElement;
    const isActive = item.classList.contains('active');
    
    // Close all FAQ items
    document.querySelectorAll('.faq-item').forEach(faq => {
        faq.classList.remove('active');
    });
    
    // Open clicked item if it wasn't already open
    if (!isActive) {
        item.classList.add('active');
    }
}

// ============================================
// Contact Form
// ============================================
function submitContact(event) {
    event.preventDefault();
    showToast('Message sent! We\'ll get back to you soon.', 'success');
    event.target.reset();
}

// ============================================
// Newsletter
// ============================================
function closeNewsletter() {
    const popup = document.getElementById('newsletterPopup');
    if (popup) {
        popup.style.display = 'none';
        localStorage.setItem('newsletterDismissed', 'true');
    }
}

function subscribeNewsletter(event) {
    if (event) event.preventDefault();
    const email = event ? event.target.querySelector('input').value : 
                  document.querySelector('.newsletter-form input').value;
    
    if (email) {
        showToast('Thanks for subscribing!', 'success');
        closeNewsletter();
    }
}

function subscribeFooter(event) {
    event.preventDefault();
    const input = event.target.querySelector('input');
    if (input.value) {
        showToast('Subscribed to newsletter!', 'success');
        input.value = '';
    }
}

// ============================================
// Scroll to Top
// ============================================
function initScrollToTop() {
    const btn = document.getElementById('scrollTop');
    if (!btn) return;
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            btn.classList.add('visible');
        } else {
            btn.classList.remove('visible');
        }
    });
}

function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ============================================
// Toast Notifications
// ============================================
function showToast(message, type = 'info') {
    // Remove existing toasts
    document.querySelectorAll('.toast').forEach(t => t.remove());
    
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    
    const icons = {
        success: 'fa-check-circle',
        error: 'fa-times-circle',
        info: 'fa-info-circle',
        warning: 'fa-exclamation-triangle'
    };
    
    toast.innerHTML = `
        <i class="fas ${icons[type] || icons.info}"></i>
        <span>${message}</span>
        <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
    `;
    
    document.body.appendChild(toast);
    
    // Trigger animation
    setTimeout(() => toast.classList.add('show'), 10);
    
    // Auto remove
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}

// ============================================
// Video Placeholder
// ============================================
function playVideo() {
    showToast('Video feature coming soon!', 'info');
}

// ============================================
// Keyboard Navigation
// ============================================
document.addEventListener('keydown', (e) => {
    // ESC to close newsletter popup
    if (e.key === 'Escape') {
        closeNewsletter();
    }
});

// Click outside to close newsletter
document.addEventListener('click', (e) => {
    const popup = document.getElementById('newsletterPopup');
    if (popup && e.target === popup) {
        closeNewsletter();
    }
});

// ============================================
// Smooth Scroll for Anchor Links
// ============================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

console.log('JobPortal Enhanced loaded successfully!');
