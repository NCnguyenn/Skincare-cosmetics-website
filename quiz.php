<?php
require_once 'db.php';
require_once 'header.php';
?>

<div class="bg-background min-h-[80vh] d-flex flex-column py-5">
  
  <!-- QUIZ PLAY STATE -->
  <div id="quizPlay" class="container-xxl px-4 d-flex flex-column flex-grow-1" style="max-width: 700px;">
    <!-- Progress header -->
    <div class="mb-5">
      <div class="d-flex align-items-center justify-content-between mb-3">
        <button id="quizBackBtn" class="btn btn-link p-0 text-decoration-none text-xs font-bold uppercase tracking-widest text-charcoal-50 hover-text-charcoal d-none">
          <i class="fa-solid fa-chevron-left me-1" style="font-size: 11px;"></i> Back
        </button>
        <div id="quizBackPlaceholder"></div> <!-- Alignment helper -->
        <span id="quizStepText" class="text-xs font-bold uppercase tracking-widest text-charcoal">
          Step 1 of 3
        </span>
      </div>
      
      <div class="w-100 bg-charcoal bg-opacity-10" style="height: 1px;">
        <div 
          id="quizProgressBar"
          class="bg-charcoal h-100 transition-all"
          style="width: 33.33%; transition: width 0.5s ease;"
        ></div>
      </div>
    </div>

    <!-- Question Area -->
    <div class="flex-grow-1 d-flex flex-column justify-content-center">
      <h2 id="quizQuestion" class="font-serif text-charcoal mb-5 text-center leading-tight" style="font-size: clamp(1.8rem, 4vw, 2.5rem);">
        What is your primary skin concern?
      </h2>

      <div id="quizOptions" class="d-flex flex-column gap-3">
        <!-- Rendered by JS -->
      </div>
    </div>
  </div>

  <!-- QUIZ PROCESSING STATE -->
  <div id="quizProcessing" class="d-none container-xxl px-4 d-flex flex-column flex-grow-1 align-items-center justify-content-center py-5">
    <div class="spinner-border text-dark mb-4" role="status" style="width: 3rem; height: 3rem;"></div>
    <h2 class="font-serif text-charcoal mb-2">Analyzing your skin profile...</h2>
    <p class="text-xs uppercase tracking-widest font-bold text-charcoal-50">Formulating your custom routine</p>
  </div>

  <!-- QUIZ RESULTS STATE -->
  <div id="quizResults" class="d-none container-xxl px-4 text-center w-100" style="max-width: 900px;">
    <span class="text-xs uppercase font-bold tracking-[0.15em] text-primary-custom mb-3 d-block">Your Custom Routine</span>
    <h1 class="font-serif text-charcoal mb-4 leading-tight" style="font-size: clamp(2rem, 4vw, 3rem);">Your Skin Prescription</h1>
    <p class="text-charcoal-70 mb-5 mx-auto" style="font-size: 14px; max-width: 480px; line-height: 1.6;">
      Based on your answers, we've curated a personalized routine perfectly suited for your unique skin needs.
    </p>

    <div class="bg-transparent border border-charcoal-10 p-4 p-md-5 mb-5">
      <h2 class="fs-3 font-serif text-charcoal mb-4">The Essentials</h2>
      
      <div id="resultsGrid" class="row row-cols-1 row-cols-md-3 g-4 justify-content-center text-start">
        <!-- JS will dynamically inject the recommended products here -->
      </div>
      
      <div class="mt-4 pt-4 border-top border-charcoal-10">
        <button id="addFullRoutineBtn" class="btn btn-premium w-100 py-3">
          Add Full Routine to Cart
        </button>
      </div>
    </div>
    
    <button id="retakeQuizBtn" class="btn btn-link text-charcoal-50 text-decoration-none text-xs font-bold uppercase tracking-widest border-bottom border-charcoal border-opacity-25 pb-1 rounded-0" style="transition: all 0.3s ease;">
      Retake Quiz
    </button>
  </div>

</div>

<script>
const quizQuestions = [
  {
    id: 'concern',
    question: 'What is your primary skin concern?',
    options: [
      { id: 'aging', label: 'Fine Lines & Aging', icon: 'wand-magic-sparkles' },
      { id: 'dryness', label: 'Dryness & Dehydration', icon: 'droplet' },
      { id: 'acne', label: 'Acne & Blemishes', icon: 'circle-exclamation' },
      { id: 'dullness', label: 'Dullness & Uneven Tone', icon: 'sun' }
    ]
  },
  {
    id: 'type',
    question: 'How does your skin feel midday?',
    options: [
      { id: 'oily', label: 'Shiny/Oily all over', icon: 'droplet' },
      { id: 'combo', label: 'Oily only in the T-zone', icon: 'sun' },
      { id: 'dry', label: 'Tight, flaky, or dry', icon: 'wind' },
      { id: 'normal', label: 'Comfortable, not too oily or dry', icon: 'wand-magic-sparkles' }
    ]
  },
  {
    id: 'sensitivity',
    question: 'Do you consider your skin sensitive?',
    options: [
      { id: 'yes', label: 'Yes, it reacts to many products', icon: 'circle-exclamation' },
      { id: 'sometimes', label: 'Sometimes, depending on active ingredients', icon: 'sun' },
      { id: 'no', label: 'No, my skin is pretty resilient', icon: 'wand-magic-sparkles' }
    ]
  }
];

// O(1) Decision-Tree Recommendation Matrix (concern x skinType -> product IDs)
const recommendationMatrix = {
  aging: {
    oily: ['Rice-Water-Bright', 'The-Ordinary-Niacinamide-10%', 'Mugwort-Calming-Cream'],
    combo: ['Rice-Water-Bright', 'The-Ordinary-Niacinamide-10%', 'Mugwort-Calming-Cream'],
    dry: ['Bamboo-Ultra-Hydrating-Toner', 'Snail-Mucin-96%-Repair-Essence', 'Mugwort-Calming-Cream'],
    normal: ['Bamboo-Ultra-Hydrating-Toner', 'Snail-Mucin-96%-Repair-Essence', 'Mugwort-Calming-Cream']
  },
  dryness: {
    oily: ['Rice-Water-Bright', 'Snail-Mucin-96%-Repair-Essence', 'Ceramides-Restore-Hand-Cream'],
    combo: ['Rice-Water-Bright', 'Snail-Mucin-96%-Repair-Essence', 'Ceramides-Restore-Hand-Cream'],
    dry: ['Bamboo-Ultra-Hydrating-Toner', 'Snail-Mucin-96%-Repair-Essence', 'Nourishing-Shea-Body-Butter'],
    normal: ['Bamboo-Ultra-Hydrating-Toner', 'Snail-Mucin-96%-Repair-Essence', 'Nourishing-Shea-Body-Butter']
  },
  acne: {
    oily: ['Green-Tea-Deep-Cleansing', 'The-Ordinary-Niacinamide-10%', 'Volcanic-Sea-Clay-Detox-Masque'],
    combo: ['Green-Tea-Deep-Cleansing', 'The-Ordinary-Niacinamide-10%', 'Volcanic-Sea-Clay-Detox-Masque'],
    dry: ['Green-Tea-Deep-Cleansing', 'The-Ordinary-Niacinamide-10%', 'Birch-Moisturizing-Soothing-Gel'],
    normal: ['Green-Tea-Deep-Cleansing', 'The-Ordinary-Niacinamide-10%', 'Birch-Moisturizing-Soothing-Gel']
  },
  dullness: {
    oily: ['Rice-Water-Bright', 'Vitamin-C-15%-Brightening-Ampoule', 'Invisible-Shield-Daily-UV-Sunscreen-SPF-50'],
    combo: ['Rice-Water-Bright', 'Vitamin-C-15%-Brightening-Ampoule', 'Invisible-Shield-Daily-UV-Sunscreen-SPF-50'],
    dry: ['Centella-Cica-Calming-Toner', 'Vitamin-C-15%-Brightening-Ampoule', 'Tone-Up-Glow-Sunscreen-SPF-45'],
    normal: ['Centella-Cica-Calming-Toner', 'Vitamin-C-15%-Brightening-Ampoule', 'Tone-Up-Glow-Sunscreen-SPF-45']
  }
};

/**
 * Performs an O(1) lookup on the recommendation matrix.
 */
function getRecommendedIds(answers) {
    const concern = answers.concern || 'dullness';
    const type = answers.type || 'normal';
    return recommendationMatrix[concern]?.[type] || ['Rice-Water-Bright', 'The-Ordinary-Niacinamide-10%', 'Mugwort-Calming-Cream'];
}

// Inject all products dynamically from PHP
const allProducts = <?php echo json_encode(getProducts()); ?>;

// Build productsMap for O(1) lookups in JavaScript
const productsMap = {};
allProducts.forEach(p => {
    productsMap[p.id] = p;
});

document.addEventListener('DOMContentLoaded', () => {
    let currentStep = 0;
    const answers = {};
    
    const quizPlay = document.getElementById('quizPlay');
    const quizProcessing = document.getElementById('quizProcessing');
    const quizResults = document.getElementById('quizResults');
    
    const backBtn = document.getElementById('quizBackBtn');
    const backPlaceholder = document.getElementById('quizBackPlaceholder');
    const stepText = document.getElementById('quizStepText');
    const progressBar = document.getElementById('quizProgressBar');
    const questionText = document.getElementById('quizQuestion');
    const optionsContainer = document.getElementById('quizOptions');
    
    function renderStep() {
        const currentQ = quizQuestions[currentStep];
        
        // Render step info
        stepText.innerText = `Step ${currentStep + 1} of ${quizQuestions.length}`;
        progressBar.style.width = `${((currentStep + 1) / quizQuestions.length) * 100}%`;
        
        // Show/hide back button
        if (currentStep > 0) {
            backBtn.classList.remove('d-none');
            backPlaceholder.classList.add('d-none');
        } else {
            backBtn.classList.add('d-none');
            backPlaceholder.classList.remove('d-none');
        }
        
        // Render Question and options
        questionText.innerText = currentQ.question;
        optionsContainer.innerHTML = '';
        
        currentQ.options.forEach(opt => {
            const btn = document.createElement('button');
            const isSelected = answers[currentQ.id] === opt.id;
            
            btn.className = `w-100 d-flex align-items-center p-4 border transition-all text-start group border-0 border-bottom rounded-0 ${
                isSelected 
                ? 'border-secondary-custom text-secondary-custom' 
                : 'bg-transparent border-charcoal-10 hover-border-charcoal'
            }`;
            
            btn.style.transition = 'all 0.3s ease';
            if (isSelected) {
                btn.style.backgroundColor = 'rgba(232, 180, 184, 0.12)';
            } else {
                btn.style.backgroundColor = 'transparent';
            }
            
            btn.innerHTML = `
              <div class="rounded-circle d-flex align-items-center justify-content-center me-4 transition-colors ${
                  isSelected ? 'bg-secondary-custom text-white' : 'bg-background border border-charcoal-10 text-charcoal group-hover:bg-charcoal/5'
              }" style="width: 40px; height: 40px; flex-shrink: 0; display: inline-flex;">
                <i class="fa-solid fa-${opt.icon}" style="font-size: 14px;"></i>
              </div>
              <span class="font-serif fs-5 ${isSelected ? 'text-secondary-custom' : 'text-charcoal-80'}">
                ${opt.label}
              </span>
            `;
            
            btn.addEventListener('click', () => {
                answers[currentQ.id] = opt.id;
                renderStep();
                
                // Auto-advance
                setTimeout(() => {
                    if (currentStep < quizQuestions.length - 1) {
                        currentStep++;
                        renderStep();
                    } else {
                        showLoaderAndResults();
                    }
                }, 400);
            });
            
            optionsContainer.appendChild(btn);
        });
    }
    
    // Back button listener
    backBtn.addEventListener('click', () => {
        if (currentStep > 0) {
            currentStep--;
            renderStep();
        }
    });
    
    // Retake button listener
    document.getElementById('retakeQuizBtn').addEventListener('click', () => {
        currentStep = 0;
        Object.keys(answers).forEach(k => delete answers[k]);
        
        quizResults.classList.add('d-none');
        quizPlay.classList.remove('d-none');
        renderStep();
    });
    
    function showLoaderAndResults() {
        quizPlay.classList.add('d-none');
        quizProcessing.classList.remove('d-none');
        
        setTimeout(() => {
            quizProcessing.classList.add('d-none');
            quizResults.classList.remove('d-none');
            renderResults();
        }, 1500);
    }
    
    function renderResults() {
        const resultsGrid = document.getElementById('resultsGrid');
        resultsGrid.innerHTML = '';
        
        const recommendedIds = getRecommendedIds(answers);
        const steps = ['Step 1: Prep', 'Step 2: Treat', 'Step 3: Hydrate'];
        
        const items = recommendedIds.map((id, index) => {
            const product = productsMap[id];
            return {
                step: steps[index],
                ...product
            };
        });
        
        let totalVal = 0;
        
        items.forEach(item => {
            if (!item || !item.id) return;
            totalVal += item.price;
            
            const card = document.createElement('div');
            card.className = 'col d-flex flex-column group text-start';
            card.innerHTML = `
                <div class="position-relative overflow-hidden border border-charcoal-10 mb-3 rounded" style="aspect-ratio: 1/1;">
                  <img src="${item.image}" alt="${item.name}" width="300" height="300" loading="lazy" class="w-100 h-100 object-fit-cover transition-transform duration-700" style="transition: transform 0.7s ease;" />
                  <div class="position-absolute top-0 start-0 m-2 px-3 py-1 text-uppercase tracking-widest fw-bold rounded-pill shadow-sm" style="font-size: 10px; background-color: rgba(255, 255, 255, 0.85); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); color: var(--color-secondary-hover); border: 1px solid rgba(232, 180, 184, 0.2);">${item.step}</div>
                </div>
                <h3 class="font-serif text-charcoal mb-1" style="font-size: 16px; line-height: 1.25;">${item.name}</h3>
                <p class="text-[11px] text-charcoal-50 uppercase tracking-widest mb-2 font-bold">$${item.price.toFixed(2)}</p>
                <button onclick="addToCart('${item.id}', '${item.name.replace(/'/g, "\\'")}', ${item.price}, '${item.image}')" class="btn btn-link p-0 border-0 border-bottom border-charcoal text-charcoal text-xs uppercase tracking-widest font-bold pb-1 text-decoration-none d-block w-fit">Add to Cart</button>
            `;
            const img = card.querySelector('img');
            card.addEventListener('mouseover', () => img.style.transform = 'scale(1.05)');
            card.addEventListener('mouseout', () => img.style.transform = 'scale(1)');
            
            resultsGrid.appendChild(card);
        });
        
        // Update add full routine button text and listener
        const addAllBtn = document.getElementById('addFullRoutineBtn');
        addAllBtn.innerText = `Add Full Routine to Cart — $${totalVal.toFixed(2)}`;
        
        addAllBtn.onclick = () => {
            // Read once
            let cart = JSON.parse(localStorage.getItem('glowcare_cart') || '[]');
            
            items.forEach(item => {
                if (!item || !item.id) return;
                const existingIndex = cart.findIndex(c => c.id === item.id);
                if (existingIndex > -1) {
                    cart[existingIndex].quantity += 1;
                } else {
                    cart.push({ id: item.id, name: item.name, price: item.price, image: item.image, quantity: 1 });
                }
            });
            
            // Write once
            localStorage.setItem('glowcare_cart', JSON.stringify(cart));
            
            updateCounters();
            showToast('Full skincare routine added to cart!', 'success');
            
            setTimeout(() => {
                window.location.href = 'cart.php';
            }, 1000);
        };
    }
    
    // Initial Render
    renderStep();
});
</script>

<?php
require_once 'footer.php';
?>
