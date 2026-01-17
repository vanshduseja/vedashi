console.log("Blog JS Loaded Successfully!");
// ===== DATA =====

const blogCategories = [
  { id:"all", name:"All Articles" },
  { id:"ayurveda", name:"Ayurveda" },
  { id:"nutrition", name:"Nutrition" },
  { id:"wellness", name:"Wellness Tips" },
  { id:"ingredients", name:"Ingredients" }
];

const blogPosts = [
  {
    id:"1",
    title:"The Ancient Wisdom of Ashwagandha",
    excerpt:"Discover how this adaptogen boosts energy and reduces stress.",
    content:`<h2>What is Ashwagandha?</h2><p>Ashwagandha is a powerful Ayurvedic herb used for centuries.</p>`,
    category:"ayurveda",
    author:"Dr. Priya Sharma",
    date:"2024-01-15",
    readTime:8,
    image: vedashiData.themeUrl + "/assets/hero1.jpg"
  },
  {
    id:"2",
    title:"5 Morning Rituals for a Balanced Day",
    excerpt:"Start your day with Ayurvedic morning practices.",
    content:`<h2>Morning Rituals</h2><p>Dinacharya helps maintain balance.</p>`,
    category:"wellness",
    author:"Maya Wellness",
    date:"2024-01-10",
    readTime:6,
    image: vedashiData.themeUrl + "/assets/hero2.jpg"
  },
  {
    id:"3",
    title:"Understanding Your Dosha",
    excerpt:"Learn Vata, Pitta and Kapha body types.",
    content:`<h2>The Three Doshas</h2><p>Each body has a dominant dosha.</p>`,
    category:"ayurveda",
    author:"Dr. Anjali Mehta",
    date:"2024-01-05",
    readTime:10,
    image: vedashiData.themeUrl + "/assets/hero2.jpg"
  },
  {
    id:"4",
    title:"Understanding Your Dosha",
    excerpt:"Learn Vata, Pitta and Kapha body types.",
    content:`<h2>The Three Doshas</h2><p>Each body has a dominant dosha.</p>`,
    category:"ayurveda",
    author:"Dr. Anjali Mehta",
    date:"2024-01-05",
    readTime:10,
    image: vedashiData.themeUrl + "/assets/hero2.jpg"
  },
  {
    id:"5",
    title:"Understanding Your Dosha",
    excerpt:"Learn Vata, Pitta and Kapha body types.",
    content:`<h2>The Three Doshas</h2><p>Each body has a dominant dosha.</p>`,
    category:"ayurveda",
    author:"Dr. Anjali Mehta",
    date:"2024-01-05",
    readTime:10,
    image: vedashiData.themeUrl + "/assets/hero2.jpg"
  },
  {
    id:"6",
    title:"Understanding Your Dosha",
    excerpt:"Learn Vata, Pitta and Kapha body types.",
    content:`<h2>The Three Doshas</h2><p>Each body has a dominant dosha.</p>`,
    category:"ayurveda",
    author:"Dr. Anjali Mehta",
    date:"2024-01-05",
    readTime:10,
    image: vedashiData.themeUrl + "/assets/hero2.jpg"
  }
];

// ===== FIXED VARIABLE ORDER =====
let selectedCategory = "all";

// ===== ROUTER =====
const app = document.getElementById("blog-app");
const params = new URLSearchParams(window.location.search);
const postId = params.get("id");

if(postId) renderDetail(postId);
else renderList();


// ===== LIST PAGE =====
function renderList(){
  app.innerHTML = `
    <section class="blog-hero">
      <h1>Discover Ayurvedic <span>Wisdom</span></h1>
      <p>Expert insights on Ayurveda, nutrition, and holistic wellness.</p>
      <div class="search-box">
        <input id="searchInput" placeholder="Search articles..."/>
      </div>
    </section>

    <div class="category-filters" id="catFilters"></div>
    <div class="article-grid" id="articleGrid"></div>
  `;

  const catBox = document.getElementById("catFilters");
  blogCategories.forEach(c=>{
    const btn = document.createElement("button");
    btn.innerText = c.name;
    btn.onclick = ()=>changeCategory(c.id,btn);
    if(c.id==="all") btn.classList.add("active");
    catBox.appendChild(btn);
  });

  document.getElementById("searchInput").addEventListener("input",renderArticles);

  renderArticles();
}

function changeCategory(cat,btn){
  selectedCategory = cat;
  document.querySelectorAll(".category-filters button").forEach(b=>b.classList.remove("active"));
  btn.classList.add("active");
  renderArticles();
}

function renderArticles(){
  const grid = document.getElementById("articleGrid");
  const search = document.getElementById("searchInput").value.toLowerCase();

  const filtered = blogPosts.filter(p=>{
    const matchCat = selectedCategory==="all" || p.category===selectedCategory;
    const matchSearch = p.title.toLowerCase().includes(search) || p.excerpt.toLowerCase().includes(search);
    return matchCat && matchSearch;
  });

  grid.innerHTML="";

  filtered.forEach(post=>{
    const card = document.createElement("div");
    card.className="article-card";
    card.onclick = ()=>location.href = window.location.pathname + "?id=" + post.id;
    card.innerHTML=`
      <img src="${post.image}">
      <div class="article-content">
        <span class="tag">${post.category}</span>
        <h3>${post.title}</h3>
        <p>${post.excerpt}</p>
        <small>${post.readTime} min read</small>
      </div>
    `;
    grid.appendChild(card);
  });
}


// ===== DETAIL PAGE =====
function renderDetail(id){
  const post = blogPosts.find(p=>p.id===id);
  if(!post){
    app.innerHTML="<h2>Article Not Found</h2>";
    return;
  }

  app.innerHTML = `
    <div class="blog-detail">
      <a class="back-btn" href="${window.location.pathname}">← Back to Blog</a>
      <h1>${post.title}</h1>
      <div class="blog-meta">
        ${post.author} • ${new Date(post.date).toDateString()} • ${post.readTime} min read
      </div>
      <img src="${post.image}" style="width:40%;border-radius:18px;margin:20px 0;">
      <div class="blog-content">${post.content}</div>
    </div>
  `;
}
