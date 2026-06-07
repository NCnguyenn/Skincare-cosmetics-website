import { useState } from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight, ChevronLeft, Droplets, Sun, Wind, Sparkles, AlertCircle } from 'lucide-react';

const questions = [
  {
    id: 'concern',
    question: 'What is your primary skin concern?',
    options: [
      { id: 'aging', label: 'Fine Lines & Aging', icon: Sparkles },
      { id: 'dryness', label: 'Dryness & Dehydration', icon: Droplets },
      { id: 'acne', label: 'Acne & Blemishes', icon: AlertCircle },
      { id: 'dullness', label: 'Dullness & Uneven Tone', icon: Sun },
    ]
  },
  {
    id: 'type',
    question: 'How does your skin feel midday?',
    options: [
      { id: 'oily', label: 'Shiny/Oily all over', icon: Droplets },
      { id: 'combo', label: 'Oily only in the T-zone', icon: Sun },
      { id: 'dry', label: 'Tight, flaky, or dry', icon: Wind },
      { id: 'normal', label: 'Comfortable, not too oily or dry', icon: Sparkles },
    ]
  },
  {
    id: 'sensitivity',
    question: 'Do you consider your skin sensitive?',
    options: [
      { id: 'yes', label: 'Yes, it reacts to many products', icon: AlertCircle },
      { id: 'sometimes', label: 'Sometimes, depending on active ingredients', icon: Sun },
      { id: 'no', label: 'No, my skin is pretty resilient', icon: Sparkles },
    ]
  }
];

export default function Quiz() {
  const [currentStep, setCurrentStep] = useState(0);
  const [answers, setAnswers] = useState<Record<string, string>>({});
  const [isProcessing, setIsProcessing] = useState(false);
  const [showResults, setShowResults] = useState(false);

  const handleSelect = (questionId: string, optionId: string) => {
    setAnswers({ ...answers, [questionId]: optionId });
    
    // Auto-advance after a short delay
    setTimeout(() => {
      if (currentStep < questions.length - 1) {
        setCurrentStep(currentStep + 1);
      } else {
        setIsProcessing(true);
        setTimeout(() => {
          setIsProcessing(false);
          setShowResults(true);
        }, 1500);
      }
    }, 400);
  };

  const handleBack = () => {
    if (currentStep > 0) {
      setCurrentStep(currentStep - 1);
    }
  };

  const handleRetake = () => {
    setCurrentStep(0);
    setAnswers({});
    setShowResults(false);
  };

  if (showResults) {
    return (
      <div className="bg-background min-h-[80vh] py-16 md:py-24">
        <div className="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <span className="text-[10px] uppercase font-bold tracking-[0.2em] text-primary mb-4 block">Your Custom Routine</span>
          <h1 className="text-4xl font-serif text-charcoal mb-6 leading-tight">Your Skin Prescription</h1>
          <p className="text-[13px] text-charcoal/70 mb-12 max-w-lg mx-auto leading-relaxed">
            Based on your answers, we've curated a personalized routine perfectly suited for your unique skin needs.
          </p>

          <div className="bg-transparent border border-charcoal/10 p-8 md:p-12 mb-10">
            <h2 className="text-2xl font-serif text-charcoal mb-8">The Essentials</h2>
            
            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
              {/* Product 1 */}
              <div className="flex flex-col group text-left">
                <div className="aspect-square bg-white border border-charcoal/5 mb-4 overflow-hidden relative">
                  <img src="https://images.unsplash.com/photo-1556228720-192a6af4e86e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Cleanser" className="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700" />
                  <div className="absolute top-2 left-2 bg-charcoal text-white text-[8px] uppercase tracking-widest px-2 py-1 font-bold">Step 1</div>
                </div>
                <h3 className="font-serif text-charcoal text-[15px] mb-1">Purifying Cleansing Gel</h3>
                <p className="text-[10px] text-charcoal/50 uppercase tracking-widest mb-2 font-bold">$32.00</p>
                <button className="text-[10px] uppercase font-bold tracking-widest text-charcoal border-b border-charcoal/30 flex w-fit pb-1 hover:border-charcoal transition-colors">Add to Cart</button>
              </div>
              
              {/* Product 2 */}
              <div className="flex flex-col group text-left">
                <div className="aspect-square bg-white border border-charcoal/5 mb-4 overflow-hidden relative">
                  <img src="https://images.unsplash.com/photo-1620916566398-39f1143ab7be?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Serum" className="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700" />
                  <div className="absolute top-2 left-2 bg-charcoal text-white text-[8px] uppercase tracking-widest px-2 py-1 font-bold">Step 2</div>
                </div>
                <h3 className="font-serif text-charcoal text-[15px] mb-1">Radiance Elixir Serum</h3>
                <p className="text-[10px] text-charcoal/50 uppercase tracking-widest mb-2 font-bold">$68.00</p>
                <button className="text-[10px] uppercase font-bold tracking-widest text-charcoal border-b border-charcoal/30 flex w-fit pb-1 hover:border-charcoal transition-colors">Add to Cart</button>
              </div>

              {/* Product 3 */}
              <div className="flex flex-col group text-left">
                <div className="aspect-square bg-white border border-charcoal/5 mb-4 overflow-hidden relative">
                  <img src="https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" alt="Moisturizer" className="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700" />
                  <div className="absolute top-2 left-2 bg-charcoal text-white text-[8px] uppercase tracking-widest px-2 py-1 font-bold">Step 3</div>
                </div>
                <h3 className="font-serif text-charcoal text-[15px] mb-1">Hydra-Restore Cream</h3>
                <p className="text-[10px] text-charcoal/50 uppercase tracking-widest mb-2 font-bold">$45.00</p>
                <button className="text-[10px] uppercase font-bold tracking-widest text-charcoal border-b border-charcoal/30 flex w-fit pb-1 hover:border-charcoal transition-colors">Add to Cart</button>
              </div>
            </div>
            
            <div className="mt-10 pt-8 border-t border-charcoal/10">
              <button className="w-full md:w-auto bg-charcoal text-white font-bold py-4 px-10 text-[10px] uppercase tracking-widest hover:bg-black transition-colors shadow-md">
                Add Full Routine to Cart — $145.00
              </button>
            </div>
          </div>
          
          <button onClick={handleRetake} className="text-[10px] uppercase font-bold tracking-widest text-charcoal/50 hover:text-charcoal transition-colors border-b border-charcoal/30 hover:border-charcoal pb-1">
            Retake Quiz
          </button>
        </div>
      </div>
    );
  }

  if (isProcessing) {
    return (
      <div className="bg-background min-h-[80vh] flex flex-col items-center justify-center py-16">
        <div className="w-16 h-16 border-2 border-charcoal/10 border-t-charcoal rounded-full animate-spin mb-8"></div>
        <h2 className="font-serif text-2xl text-charcoal mb-3">Analyzing your skin profile...</h2>
        <p className="text-[11px] uppercase tracking-widest font-bold text-charcoal/50">Formulating your custom routine</p>
      </div>
    );
  }

  const currentQ = questions[currentStep];

  return (
    <div className="bg-background min-h-[80vh] flex flex-col pt-16 pb-24">
      <div className="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 w-full flex-grow flex flex-col">
        
        {/* Progress header */}
        <div className="mb-12">
          <div className="flex items-center justify-between mb-4">
            {currentStep > 0 ? (
              <button onClick={handleBack} className="flex items-center text-[10px] font-bold uppercase tracking-widest text-charcoal/50 hover:text-charcoal transition-colors">
                <ChevronLeft className="w-3.5 h-3.5 mr-1" /> Back
              </button>
            ) : (
              <div></div> // Placeholder for alignment
            )}
            <span className="text-[10px] font-bold uppercase tracking-widest text-charcoal">
              Step {currentStep + 1} of {questions.length}
            </span>
          </div>
          
          <div className="w-full h-px bg-charcoal/10 flex">
            <div 
              className="h-full bg-charcoal transition-all duration-500 ease-out"
              style={{ width: `${((currentStep + 1) / questions.length) * 100}%` }}
            ></div>
          </div>
        </div>

        {/* Question Area */}
        <div className="flex-grow flex flex-col justify-center animate-in fade-in slide-in-from-bottom-4 duration-500">
          <h2 className="text-3xl md:text-4xl font-serif text-charcoal mb-10 text-center leading-tight">
            {currentQ.question}
          </h2>

          <div className="grid grid-cols-1 gap-4">
            {currentQ.options.map((option) => {
              const Icon = option.icon;
              const isSelected = answers[currentQ.id] === option.id;
              
              return (
                <button
                  key={option.id}
                  onClick={() => handleSelect(currentQ.id, option.id)}
                  className={`flex items-center p-5 md:p-6 border transition-all duration-300 text-left group
                    ${isSelected 
                      ? 'border-charcoal bg-charcoal/5 shadow-sm' 
                      : 'border-charcoal/10 hover:border-charcoal/30 bg-transparent'
                    }
                  `}
                >
                  <div className={`w-10 h-10 rounded-full flex items-center justify-center mr-5 transition-colors
                    ${isSelected ? 'bg-charcoal text-white' : 'bg-background border border-charcoal/10 text-charcoal group-hover:bg-charcoal/5'}
                  `}>
                    <Icon className="w-4 h-4" />
                  </div>
                  <span className={`font-serif text-[17px] ${isSelected ? 'text-charcoal' : 'text-charcoal/80'}`}>
                    {option.label}
                  </span>
                </button>
              );
            })}
          </div>
        </div>

      </div>
    </div>
  );
}
