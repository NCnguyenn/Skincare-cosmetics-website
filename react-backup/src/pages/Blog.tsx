import { Link } from 'react-router-dom';
import { mockBlogPosts } from '../data/mock';
import { ArrowRight } from 'lucide-react';

export default function Blog() {
  return (
    <div className="w-full">
      {/* Blog header */}
      <section className="bg-charcoal text-white py-24 text-center">
        <div className="max-w-3xl mx-auto px-4">
          <span className="text-[#E8B4B8] font-bold tracking-[0.2em] uppercase text-[11px] mb-4 block">Education</span>
          <h1 className="text-5xl font-serif mb-6 leading-tight">Skincare Guide</h1>
          <p className="text-white/60 text-sm max-w-lg mx-auto">Expert advice, ingredient deep-dives, and guides to achieving your healthiest glow.</p>
        </div>
      </section>

      {/* Categories Filter */}
      <div className="bg-transparent border-b border-charcoal/10 sticky top-20 z-40">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex space-x-8 overflow-x-auto py-5 text-[10px] font-bold uppercase tracking-[0.2em] hide-scrollbar">
            <button className="text-charcoal border-b border-charcoal pb-1 whitespace-nowrap">All Articles</button>
            <button className="text-charcoal/40 hover:text-charcoal transition-colors whitespace-nowrap">Routines</button>
            <button className="text-charcoal/40 hover:text-charcoal transition-colors whitespace-nowrap">Ingredients</button>
            <button className="text-charcoal/40 hover:text-charcoal transition-colors whitespace-nowrap">Skin Types</button>
            <button className="text-charcoal/40 hover:text-charcoal transition-colors whitespace-nowrap">Wellness</button>
          </div>
        </div>
      </div>

      {/* Main Blog Grid */}
      <section className="py-16 md:py-24 lg:pt-16 bg-background">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          
          {/* Featured Post */}
          <div className="mb-20 group cursor-pointer lg:flex gap-12 items-center">
            <div className="lg:w-3/5 overflow-hidden mb-6 lg:mb-0 border border-charcoal/10">
               <img src="https://images.unsplash.com/photo-1616683693504-3ea7e9ad6ece?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Featured" className="w-full aspect-[16/9] object-cover transform group-hover:scale-105 transition-transform duration-700" />
            </div>
            <div className="lg:w-2/5">
               <div className="flex items-center text-[10px] text-charcoal/50 mb-4 uppercase tracking-[0.2em] font-bold">
                 <span className="text-secondary text-[11px] text-[#A8C3A0]">Editor's Pick</span>
                 <span className="mx-3">•</span>
                 <span>Oct 15, 2023</span>
               </div>
               <h2 className="text-3xl lg:text-4xl font-serif text-charcoal mb-4 group-hover:text-charcoal/70 transition-colors leading-tight">The Future of Clean Beauty: What to Expect</h2>
               <p className="text-[13px] text-charcoal/70 mb-6 leading-relaxed">As the movement for transparency grows, we dive into the next wave of sustainable packaging and bio-engineered ingredients shaping your vanity.</p>
               <span className="inline-flex items-center text-charcoal font-bold text-[10px] uppercase tracking-widest group-hover:text-charcoal/70 border-b border-charcoal/30 group-hover:border-charcoal pb-1 transition-all">
                 Read Full Article <ArrowRight className="ml-2 w-3.5 h-3.5" />
               </span>
            </div>
          </div>

          {/* Regular Posts Grid */}
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-12">
            {mockBlogPosts.map(post => (
              <article key={post.id} className="group cursor-pointer flex flex-col h-full bg-transparent border border-charcoal/10 hover:border-charcoal/30 transition-colors pb-6">
                <div className="overflow-hidden mb-6 aspect-[4/3] w-full border-b border-charcoal/10">
                  <img src={post.image} alt={post.title} className="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700" />
                </div>
                <div className="px-6 flex flex-col flex-grow">
                  <div className="flex items-center text-[9px] text-charcoal/40 mb-3 uppercase tracking-widest font-bold">
                    <span className="text-charcoal/60">{post.category}</span>
                    <span className="mx-2">•</span>
                    <span>{post.date}</span>
                  </div>
                  <h3 className="text-[17px] font-serif text-charcoal mb-3 group-hover:text-charcoal/70 transition-colors line-clamp-2 leading-tight">{post.title}</h3>
                  <p className="text-[12px] text-charcoal/60 mb-6 line-clamp-3 leading-relaxed">{post.summary}</p>
                  
                  <div className="mt-auto pt-4 border-t border-charcoal/10 uppercase tracking-[0.2em] text-[9px] font-bold text-charcoal/70 group-hover:text-charcoal flex items-center">
                    Read More <ArrowRight className="w-3 h-3 ml-2 transition-transform group-hover:translate-x-1" />
                  </div>
                </div>
              </article>
            ))}
          </div>

          <div className="mt-20 text-center">
            <button className="border border-charcoal/20 text-charcoal px-10 py-4 text-[10px] font-bold uppercase tracking-widest hover:border-charcoal hover:bg-charcoal/5 transition-colors">
              Load More Articles
            </button>
          </div>

        </div>
      </section>
    </div>
  );
}
