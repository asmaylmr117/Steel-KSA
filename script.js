window.addEventListener('load', () => {
    const loader = document.getElementById('loading-screen');
    if (loader) {
        setTimeout(() => {
            loader.style.opacity = '0';
            setTimeout(() => loader.style.display = 'none', 800);
        }, 1500);
    }
});

const openMenu = document.getElementById('open-sidebar');
const closeMenu = document.getElementById('close-sidebar');
const sidebar = document.getElementById('sidebar-menu');
const sideLinks = document.querySelectorAll('.sidebar-link');
const navLinks = document.querySelectorAll('.nav-item');
const sections = document.querySelectorAll('section');

if (openMenu && sidebar) {
    openMenu.onclick = () => sidebar.classList.add('active');
}
if (closeMenu && sidebar) {
    closeMenu.onclick = () => sidebar.classList.remove('active');
}

sideLinks.forEach(link => {
    link.onclick = () => sidebar.classList.remove('active');
});

window.onscroll = () => {
    let current = "";
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        if (pageYOffset >= sectionTop - 150) {
            current = section.getAttribute('id');
        }
    });

    [...navLinks, ...sideLinks].forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('data-nav') === current) {
            link.classList.add('active');
        }
    });

    const header = document.querySelector('.top-header');
    const glassNav = document.querySelector('.glass-navigation');
    if (header && glassNav) {
        if (window.scrollY > 100) {
            header.style.transform = 'translateY(-10px)';
            glassNav.style.background = 'rgba(1, 25, 59, 0.9)';
        } else {
            header.style.transform = 'translateY(0)';
            glassNav.style.background = 'rgba(1, 25, 59, 0.4)';
        }
    }

    const floatBtns = document.querySelectorAll('.float-btn');
    floatBtns.forEach(btn => {
        if (window.scrollY > 300) {
            btn.style.transform = 'scale(1)';
        } else {
            btn.style.transform = 'scale(0)';
        }
    });
};

const counters = document.querySelectorAll('.counter');
const startCounters = () => {
    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-target');
            const count = +counter.innerText;
            const inc = target / 200;
            if (count < target) {
                counter.innerText = Math.ceil(count + inc);
                setTimeout(updateCount, 15);
            } else {
                if (target === 24) counter.innerText = "24/7";
                else if (target === 100) counter.innerText = "100%";
                else counter.innerText = target + "+";
            }
        };
        updateCount();
    });
};

const statsArea = document.querySelector('.about-visual-box') || document.querySelector('.about-stats');
if (statsArea) {
    const observerStats = new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
            startCounters();
            observerStats.unobserve(statsArea);
        }
    }, { threshold: 0.5 });
    observerStats.observe(statsArea);
}

const genericReveal = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
            genericReveal.unobserve(entry.target);
        }
    });
}, { threshold: 0.1 });

document.querySelectorAll('.service-card-premium, .gallery-item, .t-card-art, .solid-c').forEach((el, idx) => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(40px)';
    el.style.transition = `0.6s cubic-bezier(0.4, 0, 0.2, 1) ${idx % 3 * 0.1}s`;
    genericReveal.observe(el);
});

const nodes = document.querySelectorAll('.why-node');
if (nodes.length > 0) {
    const whyObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = entry.target.classList.contains('node-2') || entry.target.classList.contains('node-4') ? 'translateY(30px)' : 'translateY(0)';
                }, index * 200);
                whyObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    nodes.forEach(node => {
        node.style.opacity = '0';
        whyObserver.observe(node);
    });
}

document.querySelectorAll('.faq-question').forEach(question => {
    question.onclick = () => {
        const item = question.parentElement;
        document.querySelectorAll('.faq-item').forEach(other => {
            if (other !== item) other.classList.remove('active');
        });
        item.classList.toggle('active');
    };
});

document.querySelectorAll('img').forEach(img => {
    img.setAttribute('loading', 'lazy');
});
function renderBlogOnHomepage() {
    const blogGrid = document.querySelector('.blog-grid');
    if (!blogGrid) return;

    const savedArticles = localStorage.getItem('steel_articles');
    if (!savedArticles) return; // إذا لم تكن هناك تعديلات تُترك المقالات الثابتة

    const articles = JSON.parse(savedArticles);
    blogGrid.innerHTML = '';

    Object.keys(articles).forEach(id => {
        const art = articles[id];
        
        // اقتطاع جزء بسيط من المحتوى للعرض المبدئي
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = art.content;
        const plainText = tempDiv.innerText || tempDiv.textContent || "";
        const excerpt = plainText.substring(0, 100) + "...";

        const card = document.createElement('div');
        card.className = 'blog-card';
        card.innerHTML = `
            <div class="blog-img-box">
                <img src="${art.image}" alt="${art.title}">
            </div>
            <div class="blog-info">
                <h3>${art.title}</h3>
                <p>${excerpt}</p>
                <a href="article.html?id=${id}" class="read-more-btn">اقرأ المزيد</a>
            </div>
        `;
        blogGrid.appendChild(card);
    });
}

document.addEventListener('DOMContentLoaded', renderBlogOnHomepage);