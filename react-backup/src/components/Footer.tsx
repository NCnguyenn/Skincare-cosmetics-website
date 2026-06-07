import { Link } from 'react-router-dom';
import { Facebook, Instagram, Twitter } from 'lucide-react';

export default function Footer() {
  return (
    <footer className="bg-white border-t border-charcoal/10 text-charcoal pt-16 pb-8">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
          
          {/* Brand Story */}
          <div className="col-span-1 lg:col-span-1">
            <h3 className="text-xs font-bold uppercase tracking-widest mb-4">Our Philosophy</h3>
            <p className="text-[11px] text-charcoal/50 leading-relaxed mb-6 max-w-[240px]">
              Sustainable, authentic skincare crafted with purity and precision. We believe in beauty that transcends trends.
            </p>
            <div className="flex gap-4">
              <a href="#" className="w-7 h-7 rounded-full border border-charcoal/10 flex items-center justify-center opacity-60 hover:opacity-100 transition-opacity text-charcoal"><Instagram className="h-3 w-3" /></a>
              <a href="#" className="w-7 h-7 rounded-full border border-charcoal/10 flex items-center justify-center opacity-60 hover:opacity-100 transition-opacity text-charcoal"><Facebook className="h-3 w-3" /></a>
              <a href="#" className="w-7 h-7 rounded-full border border-charcoal/10 flex items-center justify-center opacity-60 hover:opacity-100 transition-opacity text-charcoal"><Twitter className="h-3 w-3" /></a>
            </div>
          </div>

          {/* Quick Links */}
          <div>
            <h3 className="text-xs font-bold uppercase tracking-widest mb-4">Quick Navigation</h3>
            <ul className="space-y-3">
              <li><Link to="/about" className="text-[11px] text-charcoal/70 hover:text-secondary transition-colors uppercase tracking-wider">About Us</Link></li>
              <li><Link to="/shop" className="text-[11px] text-charcoal/70 hover:text-secondary transition-colors uppercase tracking-wider">Shop All</Link></li>
              <li><Link to="/blog" className="text-[11px] text-charcoal/70 hover:text-secondary transition-colors uppercase tracking-wider">Skincare Guide</Link></li>
              <li><Link to="/quiz" className="text-[11px] text-charcoal/70 hover:text-secondary transition-colors uppercase tracking-wider">Skin Type Quiz</Link></li>
              <li><Link to="/contact" className="text-[11px] text-charcoal/70 hover:text-secondary transition-colors uppercase tracking-wider">Contact Us</Link></li>
            </ul>
          </div>

          {/* Help & Policies */}
          <div>
            <h3 className="text-xs font-bold uppercase tracking-widest mb-4">Customer Care</h3>
            <ul className="space-y-3">
              <li><Link to="/profile" className="text-[11px] text-charcoal/70 hover:text-secondary transition-colors uppercase tracking-wider">My Profile</Link></li>
              <li><a href="#" className="text-[11px] text-charcoal/70 hover:text-secondary transition-colors uppercase tracking-wider">Shipping & Returns</a></li>
              <li><a href="#" className="text-[11px] text-charcoal/70 hover:text-secondary transition-colors uppercase tracking-wider">FAQ</a></li>
              <li><a href="#" className="text-[11px] text-charcoal/70 hover:text-secondary transition-colors uppercase tracking-wider">Privacy Policy</a></li>
            </ul>
          </div>

          {/* Newsletter Form */}
          <div>
            <h3 className="text-xs font-bold uppercase tracking-widest mb-4">Newsletter</h3>
            <p className="text-[11px] text-charcoal/50 mb-4 max-w-[240px]">Subscribe for exclusive offers, new arrivals, and skincare tips.</p>
            <form className="flex w-full" onSubmit={(e) => { e.preventDefault(); alert('Subscribed!')}}>
              <input 
                type="email" 
                placeholder="your@email.com" 
                className="flex-1 bg-transparent border-b border-charcoal/30 text-[11px] py-1 px-2 outline-none focus:border-charcoal text-charcoal placeholder-charcoal/40"
                required
              />
              <button 
                type="submit" 
                className="border-b border-charcoal/30 px-3 text-[10px] uppercase font-bold tracking-widest text-charcoal hover:border-charcoal transition-colors hover:text-secondary"
              >
                Join
              </button>
            </form>
          </div>

        </div>
        
        <div className="pt-8 border-t border-charcoal/10 flex flex-col md:flex-row justify-between items-center gap-4">
          <p className="text-[9px] uppercase tracking-widest text-charcoal/50">© {new Date().getFullYear()} GLOWCARE LUXE. ALL RIGHTS RESERVED.</p>
        </div>
      </div>
    </footer>
  );
}
