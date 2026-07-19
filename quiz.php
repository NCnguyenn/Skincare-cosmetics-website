<?php
require_once 'db.php';
require_once 'header.php';

$breadcrumbs = [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Skin Consultation Quiz']
];
require __DIR__ . '/partials/breadcrumb.php';
?>

<style>
/* Custom Animations & Styles for Quiz */
.quiz-container {
    min-height: 85vh;
    display: flex;
    flex-direction: column;
}
.intro-bg {
    background: linear-gradient(135deg, rgba(248,245,242,1) 0%, rgba(232,180,184,0.15) 100%);
}
.option-card {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 2px solid transparent;
    cursor: pointer;
    background-color: white;
}
.option-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.01);
    border-color: rgba(232, 180, 184, 0.5); /* Secondary custom with opacity */
}
.option-card.selected {
    border-color: var(--color-secondary-custom);
    background-color: rgba(232, 180, 184, 0.08);
}
.option-icon {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    transition: all 0.3s ease;
    background-color: rgba(0,0,0,0.03);
    color: var(--color-charcoal);
}
.option-card:hover .option-icon {
    background-color: rgba(232, 180, 184, 0.2);
    color: var(--color-secondary-custom);
    transform: scale(1.05);
}
.option-card.selected .option-icon {
    background-color: var(--color-secondary-custom);
    color: white;
}
.fade-in {
    animation: fadeIn 0.5s ease forwards;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Radar Scan Animation for Processing */
.scan-container {
    position: relative;
    width: 150px;
    height: 150px;
    border-radius: 50%;
    border: 2px solid rgba(232, 180, 184, 0.3);
    overflow: hidden;
    margin: 0 auto;
}
.scan-line {
    position: absolute;
    top: 0;
    left: 50%;
    width: 2px;
    height: 100%;
    background: var(--color-secondary-custom);
    box-shadow: 0 0 15px 5px rgba(232, 180, 184, 0.5);
    transform-origin: center center;
    animation: radarScan 2s linear infinite;
}
@keyframes radarScan {
    0% { transform: translateX(-50%) rotate(0deg); }
    100% { transform: translateX(-50%) rotate(360deg); }
}
.scan-text {
    animation: pulseText 1.5s infinite alternate;
}
@keyframes pulseText {
    0% { opacity: 0.5; }
    100% { opacity: 1; }
}
</style>

<div class="quiz-container bg-background">
  
  <!-- INTRO STATE -->
  <div id="quizIntro" class="flex-grow-1 d-flex flex-column align-items-center justify-content-center text-center py-5 intro-bg fade-in">
    <div class="container-xxl px-4" style="max-width: 800px;">
        <span class="text-xs uppercase font-bold tracking-[0.2em] text-secondary-custom mb-3 d-block">Personalized For You</span>
        <h1 class="font-serif text-charcoal mb-4 leading-tight" style="font-size: clamp(2.5rem, 5vw, 4rem);">Discover Your Signature Routine</h1>
        <p class="text-charcoal-70 mb-5 mx-auto" style="font-size: 1.1rem; max-width: 500px; line-height: 1.8;">
            Answer a few quick questions about your skin type, concerns, and lifestyle. Our intelligent engine will curate a personalized 4-step regimen designed to deliver real results.
        </p>
        <button id="startQuizBtn" class="btn btn-premium px-5 py-3 text-uppercase tracking-widest font-bold" style="font-size: 13px;">
            Begin Analysis
        </button>
    </div>
  </div>

  <!-- QUIZ PLAY STATE -->
  <div id="quizPlay" class="d-none container-xxl px-4 d-flex flex-column flex-grow-1 py-5" style="max-width: 850px;">
    <!-- Progress header -->
    <div class="mb-5 fade-in">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <button id="quizBackBtn" class="btn btn-link p-0 text-decoration-none text-xs font-bold uppercase tracking-widest text-charcoal-50 hover-text-charcoal transition-colors">
          <i class="fa-solid fa-arrow-left me-2"></i> Back
        </button>
        <div id="quizBackPlaceholder" class="d-none"></div>
        <span class="d-flex align-items-center gap-2">
            <span class="spinner-grow spinner-grow-sm text-secondary-custom" role="status" style="width: 8px; height: 8px;"></span>
            <span id="quizStepText" class="text-xs font-bold uppercase tracking-[0.15em] text-charcoal">
                Step 1 of 5
            </span>
        </span>
      </div>
      
      <div class="w-100 bg-charcoal bg-opacity-10 rounded-pill overflow-hidden" style="height: 4px;">
        <div 
          id="quizProgressBar"
          class="bg-secondary-custom h-100"
          style="width: 20%; transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);"
        ></div>
      </div>
    </div>

    <!-- Question Area -->
    <div class="flex-grow-1 d-flex flex-column justify-content-center">
      <h2 id="quizQuestion" class="font-serif text-charcoal mb-3 text-center leading-tight fade-in" style="font-size: clamp(1.8rem, 4vw, 2.8rem);">
        What is your primary goal?
      </h2>
      <p id="quizSubtitle" class="text-center text-charcoal-60 mb-5 fade-in">Select the option that best describes your main focus.</p>

      <div id="quizOptions" class="row row-cols-1 row-cols-sm-2 g-3 fade-in">
        <!-- Rendered by JS -->
      </div>
    </div>
  </div>

  <!-- QUIZ PROCESSING STATE -->
  <div id="quizProcessing" class="d-none container-xxl px-4 d-flex flex-column flex-grow-1 align-items-center justify-content-center py-5 intro-bg">
    <div class="scan-container mb-5">
        <div class="scan-line"></div>
        <div class="w-100 h-100 d-flex align-items-center justify-content-center opacity-25">
            <i class="fa-solid fa-fingerprint" style="font-size: 60px; color: var(--color-charcoal);"></i>
        </div>
    </div>
    <h2 class="font-serif text-charcoal mb-3">Analyzing your profile</h2>
    <p id="processingText" class="text-xs uppercase tracking-[0.2em] font-bold text-secondary-custom scan-text">Scanning skin characteristics...</p>
  </div>

  <!-- QUIZ RESULTS STATE -->
  <div id="quizResults" class="d-none container-xxl px-4 py-5 flex-grow-1 d-flex flex-column align-items-center w-100">
    <div class="text-center mb-5 fade-in" style="max-width: 600px;">
        <span class="text-xs uppercase font-bold tracking-[0.15em] text-secondary-custom mb-3 d-block">Analysis Complete</span>
        <h1 class="font-serif text-charcoal mb-4 leading-tight" style="font-size: clamp(2rem, 4vw, 3.5rem);">Your Prescription</h1>
        <p class="text-charcoal-70 mx-auto" style="font-size: 1.1rem; line-height: 1.7;">
          Based on your profile, we've formulated a targeted 4-step routine to optimize your skin health and achieve your goals.
        </p>
    </div>

    <div class="bg-white p-4 p-md-5 mb-5 shadow-sm rounded w-100 fade-in border border-charcoal-10" style="max-width: 1000px;">
      
      <div id="resultsGrid" class="row row-cols-1 row-cols-md-4 g-4 text-start">
        <!-- JS will dynamically inject the recommended products here -->
      </div>
      
      <div class="mt-5 pt-4 border-top border-charcoal-10 d-flex flex-column flex-md-row align-items-center justify-content-between gap-4">
        <div>
            <h3 class="font-serif fs-4 mb-1">Complete Routine</h3>
            <p class="text-charcoal-60 text-sm mb-0">Experience the synergistic benefits of all 4 steps.</p>
        </div>
        <button id="addFullRoutineBtn" class="btn btn-premium px-5 py-3 text-uppercase tracking-widest font-bold" style="font-size: 13px; min-width: 250px;">
          Add to Cart
        </button>
      </div>
    </div>
    
    <button id="retakeQuizBtn" class="btn btn-link text-charcoal-50 text-decoration-none text-xs font-bold uppercase tracking-widest border-bottom border-charcoal border-opacity-25 pb-1 rounded-0 hover-text-charcoal transition-colors fade-in">
      Retake Assessment
    </button>
  </div>

</div>

<script>
// --- QUIZ DATA ---
const quizQuestions = [
  {
    id: 'goal',
    question: 'What is your primary skin goal?',
    subtitle: 'Choose the main concern you want to address.',
    options: [
      { id: 'acne', label: 'Clear Breakouts & Acne', icon: 'shield-virus' },
      { id: 'aging', label: 'Reduce Fine Lines & Firm', icon: 'spa' },
      { id: 'hydration', label: 'Deep Hydration & Repair', icon: 'droplet' },
      { id: 'brighten', label: 'Brighten & Even Tone', icon: 'sun' }
    ]
  },
  {
    id: 'type',
    question: 'How does your skin feel midday?',
    subtitle: 'This helps us determine your core skin type.',
    options: [
      { id: 'oily', label: 'Shiny or oily all over', icon: 'oil-can' },
      { id: 'dry', label: 'Tight, flaky, or dry', icon: 'wind' },
      { id: 'combo', label: 'Oily T-zone, dry cheeks', icon: 'adjust' },
      { id: 'normal', label: 'Comfortable & balanced', icon: 'leaf' }
    ]
  },
  {
    id: 'sensitivity',
    question: 'Is your skin easily irritated?',
    subtitle: 'Do you experience redness or stinging from products?',
    options: [
      { id: 'yes', label: 'Yes, very sensitive', icon: 'feather' },
      { id: 'sometimes', label: 'Sometimes, occasionally', icon: 'balance-scale' },
      { id: 'no', label: 'No, pretty resilient', icon: 'shield-halved' }
    ]
  },
  {
    id: 'age',
    question: 'What is your age range?',
    subtitle: 'Skin needs change throughout our lives.',
    options: [
      { id: 'under25', label: 'Under 25', icon: 'seedling' },
      { id: '25-35', label: '25 - 35', icon: 'fan' },
      { id: '36-45', label: '36 - 45', icon: 'clock' },
      { id: 'over45', label: 'Over 45', icon: 'hourglass' }
    ]
  },
  {
    id: 'environment',
    question: 'What is your typical environment?',
    subtitle: 'External factors heavily impact skin health.',
    options: [
      { id: 'city', label: 'City / Urban (Pollution)', icon: 'city' },
      { id: 'office', label: 'Indoors / Air Conditioned', icon: 'building' },
      { id: 'outdoors', label: 'Outdoors / Sun Exposure', icon: 'tree' },
      { id: 'humid', label: 'Hot & Humid', icon: 'temperature-high' }
    ]
  }
];

// Load all products from DB via PHP
const allProducts = <?php echo json_encode(getProducts()); ?>;

// --- SCORING ENGINE ---
function calculateScore(product, answers) {
    let score = 0;
    const desc = (product.description + ' ' + product.productDetail + ' ' + product.benefits).toLowerCase();
    
    // Base checks based on skin type compatibility
    const prodType = product.skinType.toLowerCase();
    if (prodType.includes('all skin types')) score += 1;
    if (answers.type === 'oily' && prodType.includes('oily')) score += 3;
    if (answers.type === 'dry' && prodType.includes('dry')) score += 3;
    if (answers.type === 'combo' && (prodType.includes('combination') || prodType.includes('all'))) score += 2;
    
    // Goal matching
    if (answers.goal === 'acne') {
        if (desc.includes('acne') || desc.includes('blemish') || desc.includes('pore') || desc.includes('sebum')) score += 4;
        if (product.id === 'The-Ordinary-Niacinamide-10%' || product.id === 'Green-Tea-Deep-Cleansing' || product.id === 'Volcanic-Sea-Clay-Detox-Masque') score += 5;
    }
    if (answers.goal === 'aging') {
        if (desc.includes('aging') || desc.includes('firm') || desc.includes('collagen') || desc.includes('wrinkle')) score += 4;
        if (product.id === 'Vitamin-C-15%-Brightening-Ampoule' || product.id === 'Snail-Mucin-96%-Repair-Essence') score += 5;
    }
    if (answers.goal === 'hydration') {
        if (desc.includes('hydrat') || desc.includes('moisture') || desc.includes('dryness')) score += 4;
        if (product.id === 'Bamboo-Ultra-Hydrating-Toner' || product.id === 'Birch-Moisturizing-Soothing-Gel') score += 5;
    }
    if (answers.goal === 'brighten') {
        if (desc.includes('bright') || desc.includes('dull') || desc.includes('glow') || desc.includes('vitamin c')) score += 4;
        if (product.id === 'Vitamin-C-15%-Brightening-Ampoule' || product.id === 'Rice-Water-Bright') score += 5;
    }

    // Sensitivity matching
    if (answers.sensitivity === 'yes') {
        if (desc.includes('sensitiv') || desc.includes('calm') || desc.includes('sooth') || desc.includes('centella') || desc.includes('mugwort')) score += 4;
        if (desc.includes('acid') && !desc.includes('hyaluronic')) score -= 3; // Penalize strong acids
        if (product.id === 'Mugwort-Calming-Cream' || product.id === 'Centella-Cica-Calming-Toner') score += 5;
    }

    // Age matching
    if ((answers.age === '36-45' || answers.age === 'over45')) {
        if (desc.includes('anti-aging') || desc.includes('repair') || product.type === 'Serums') score += 2;
    }
    if (answers.age === 'under25' && answers.goal === 'acne') {
        if (product.id === 'Green-Tea-Deep-Cleansing') score += 2;
    }

    // Environment matching
    if (answers.environment === 'outdoors' && product.type === 'Sunscreens') {
        score += 5;
    }
    if (answers.environment === 'office' && (desc.includes('hydration') || product.id === 'Bamboo-Ultra-Hydrating-Toner')) {
        score += 3;
    }
    if (answers.environment === 'humid' && (desc.includes('lightweight') || desc.includes('gel'))) {
        score += 2;
    }
    if (answers.environment === 'humid' && (desc.includes('rich') || desc.includes('butter'))) {
        score -= 2;
    }

    return score;
}

function getRecommendedRoutine(answers) {
    // Separate products into categories
    const cleansers = allProducts.filter(p => p.type === 'Cleansers');
    const treatments = allProducts.filter(p => p.type === 'Toners' || p.type === 'Serums');
    const moisturizers = allProducts.filter(p => p.type === 'Moisturizers' && p.category !== 'Bodycare');
    const protectors = allProducts.filter(p => p.type === 'Sunscreens' || p.type === 'Masks'); // Masks as alternative
    
    // Sort each category by score
    const sortByScore = (a, b) => calculateScore(b, answers) - calculateScore(a, answers);
    
    cleansers.sort(sortByScore);
    treatments.sort(sortByScore);
    moisturizers.sort(sortByScore);
    protectors.sort(sortByScore);

    // Return top from each category for a 4-step routine
    return [
        cleansers[0] || allProducts.find(p => p.id === 'Rice-Water-Bright'),
        treatments[0] || allProducts.find(p => p.id === 'Bamboo-Ultra-Hydrating-Toner'),
        moisturizers[0] || allProducts.find(p => p.id === 'Mugwort-Calming-Cream'),
        protectors[0] || allProducts.find(p => p.id === 'Invisible-Shield-Daily-UV-Sunscreen-SPF-50')
    ];
}

// --- UI LOGIC ---
document.addEventListener('DOMContentLoaded', () => {
    let currentStep = 0;
    const answers = {};
    
    // State Containers
    const introState = document.getElementById('quizIntro');
    const playState = document.getElementById('quizPlay');
    const processingState = document.getElementById('quizProcessing');
    const resultsState = document.getElementById('quizResults');
    
    // Elements
    const startBtn = document.getElementById('startQuizBtn');
    const backBtn = document.getElementById('quizBackBtn');
    const backPlaceholder = document.getElementById('quizBackPlaceholder');
    const stepText = document.getElementById('quizStepText');
    const progressBar = document.getElementById('quizProgressBar');
    const questionText = document.getElementById('quizQuestion');
    const subtitleText = document.getElementById('quizSubtitle');
    const optionsContainer = document.getElementById('quizOptions');
    const processingText = document.getElementById('processingText');
    
    // Start Quiz
    startBtn.addEventListener('click', () => {
        introState.classList.add('d-none');
        playState.classList.remove('d-none');
        renderStep();
    });

    function renderStep() {
        const currentQ = quizQuestions[currentStep];
        
        // Re-trigger fade animation
        questionText.classList.remove('fade-in');
        subtitleText.classList.remove('fade-in');
        optionsContainer.classList.remove('fade-in');
        void questionText.offsetWidth; // trigger reflow
        questionText.classList.add('fade-in');
        subtitleText.classList.add('fade-in');
        optionsContainer.classList.add('fade-in');
        
        // Update Header
        stepText.innerText = `Step ${currentStep + 1} of ${quizQuestions.length}`;
        progressBar.style.width = `${((currentStep + 1) / quizQuestions.length) * 100}%`;
        
        if (currentStep > 0) {
            backBtn.classList.remove('d-none');
            backPlaceholder.classList.add('d-none');
        } else {
            backBtn.classList.add('d-none');
            backPlaceholder.classList.remove('d-none');
        }
        
        // Update Content
        questionText.innerText = currentQ.question;
        subtitleText.innerText = currentQ.subtitle;
        optionsContainer.innerHTML = '';
        
        currentQ.options.forEach(opt => {
            const isSelected = answers[currentQ.id] === opt.id;
            const col = document.createElement('div');
            col.className = 'col';
            
            col.innerHTML = `
                <div class="option-card h-100 rounded p-4 d-flex align-items-center ${isSelected ? 'selected' : ''}" data-id="${opt.id}">
                    <div class="option-icon me-4 flex-shrink-0">
                        <i class="fa-solid fa-${opt.icon}"></i>
                    </div>
                    <span class="font-serif fs-5 text-charcoal" style="line-height: 1.2;">
                        ${opt.label}
                    </span>
                </div>
            `;
            
            const card = col.querySelector('.option-card');
            card.addEventListener('click', () => {
                // Remove selected from others
                optionsContainer.querySelectorAll('.option-card').forEach(c => c.classList.remove('selected'));
                card.classList.add('selected');
                
                answers[currentQ.id] = opt.id;
                
                // Auto advance after slight delay
                setTimeout(() => {
                    if (currentStep < quizQuestions.length - 1) {
                        currentStep++;
                        renderStep();
                    } else {
                        showProcessing();
                    }
                }, 400);
            });
            
            optionsContainer.appendChild(col);
        });
    }
    
    // Back Navigation
    backBtn.addEventListener('click', () => {
        if (currentStep > 0) {
            currentStep--;
            renderStep();
        }
    });
    
    // Retake Navigation
    document.getElementById('retakeQuizBtn').addEventListener('click', () => {
        currentStep = 0;
        for (let key in answers) delete answers[key];
        resultsState.classList.add('d-none');
        introState.classList.remove('d-none');
    });
    
    function showProcessing() {
        playState.classList.add('d-none');
        processingState.classList.remove('d-none');
        
        const texts = [
            "Analyzing skin type...",
            "Evaluating concerns...",
            "Matching ingredients...",
            "Formulating routine..."
        ];
        let tIndex = 0;
        
        const textInterval = setInterval(() => {
            tIndex++;
            if(tIndex < texts.length) {
                processingText.innerText = texts[tIndex];
            }
        }, 800);
        
        setTimeout(() => {
            clearInterval(textInterval);
            processingState.classList.add('d-none');
            resultsState.classList.remove('d-none');
            renderResults();
        }, 3500); // 3.5 seconds of "processing"
    }
    
    function renderResults() {
        const resultsGrid = document.getElementById('resultsGrid');
        resultsGrid.innerHTML = '';
        
        const routine = getRecommendedRoutine(answers);
        const steps = [
            { name: 'Step 1: Cleanse', desc: 'Removes impurities without stripping skin.' },
            { name: 'Step 2: Treat', desc: 'Targeted action for your primary concerns.' },
            { name: 'Step 3: Moisturize', desc: 'Locks in hydration and repairs barrier.' },
            { name: 'Step 4: Protect', desc: 'Defends against environmental damage.' }
        ];
        
        let totalVal = 0;
        
        routine.forEach((item, index) => {
            if (!item) return;
            totalVal += item.price;
            
            const col = document.createElement('div');
            col.className = 'col position-relative';
            
            // Generate a reason why
            let reason = "Selected based on your profile.";
            if(index === 0 && answers.goal === 'acne') reason = "Deep cleanses to prevent breakouts.";
            if(index === 1 && answers.goal === 'aging') reason = "Boosts collagen and firmness.";
            if(index === 2 && answers.sensitivity === 'yes') reason = "Soothes and calms irritation.";
            if(index === 3 && answers.environment === 'outdoors') reason = "Maximum defense against UV rays.";
            if(index === 1 && answers.goal === 'hydration') reason = "Provides a deep surge of moisture.";

            col.innerHTML = `
                <div class="h-100 d-flex flex-column group">
                    <span class="text-[10px] uppercase font-bold tracking-widest text-secondary-custom mb-1">${steps[index].name}</span>
                    <p class="text-xs text-charcoal-50 mb-3 line-clamp-2" style="min-height: 36px;">${reason}</p>
                    
                    <div class="position-relative overflow-hidden border border-charcoal-10 mb-3 rounded flex-grow-1 d-flex align-items-center justify-content-center p-3 bg-white" style="aspect-ratio: 1/1;">
                        <img src="${item.image}" alt="${item.name}" loading="lazy" class="img-fluid object-fit-contain transition-transform duration-700" style="max-height: 100%; transition: transform 0.7s ease;" />
                        ${window.LumenoraProductTags.render(item.tag)}
                    </div>
                    
                    <h3 class="font-serif text-charcoal mb-2" style="font-size: 15px; line-height: 1.3; min-height: 40px;">${item.name}</h3>
                    <div class="mt-auto d-flex align-items-center justify-content-between">
                        <p class="text-[12px] text-charcoal-70 mb-0 font-bold">$${item.price.toFixed(2)}</p>
                        <button onclick="addToCart('${item.id}', '${item.name.replace(/'/g, "\\'")}', ${item.price}, '${item.image}')" class="btn btn-link p-0 text-secondary-custom hover-text-charcoal transition-colors">
                            <i class="fa-solid fa-plus-circle fs-5"></i>
                        </button>
                    </div>
                </div>
            `;
            
            const img = col.querySelector('img');
            col.addEventListener('mouseover', () => img.style.transform = 'scale(1.08)');
            col.addEventListener('mouseout', () => img.style.transform = 'scale(1)');
            
            resultsGrid.appendChild(col);
        });
        
        // Update add full routine button
        const addAllBtn = document.getElementById('addFullRoutineBtn');
        addAllBtn.innerText = `Add Routine to Cart — $${totalVal.toFixed(2)}`;
        
        addAllBtn.onclick = () => {
            const storage = window.LumenoraStorage;
            const productMap = window.PRODUCT_MAP || {};
            let cart = storage
                ? storage.normalizeCartItems(storage.readJsonStorage('glowcare_cart', []), productMap)
                : [];
            
            routine.forEach(item => {
                if (!item) return;
                const existingIndex = cart.findIndex(c => c.id === item.id);
                if (existingIndex > -1) {
                    cart[existingIndex].quantity += 1;
                } else {
                    cart.push({ id: item.id, quantity: 1 });
                }
            });
            
            if (storage) {
                storage.writeJsonStorage('glowcare_cart', storage.normalizeCartItems(cart, productMap));
            }
            updateCounters();
            showToast('Full signature routine added to cart!', 'success');
            
            setTimeout(() => {
                window.location.href = 'cart.php';
            }, 1000);
        };
    }
});
</script>

<?php
require_once 'footer.php';
?>
