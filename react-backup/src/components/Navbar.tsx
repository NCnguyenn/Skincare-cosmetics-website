import { Link } from 'react-router-dom';
import { ShoppingBag, Heart, User, Search, Menu, X } from 'lucide-react';
import { useState } from 'react';

export default function Navbar() {
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);

  return (
    <header className="sticky top-0 z-50 w-full bg-white/80 backdrop-blur-md border-b border-charcoal/15">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div className="flex justify-between items-center h-[70px]">
          
          {/* Mobile menu button */}
          <div className="flex items-center lg:hidden">
            <button 
              onClick={() => setIsMobileMenuOpen(!isMobileMenuOpen)}
              className="text-gray-600 hover:text-charcoal focus:outline-none"
            >
              <Menu className="h-6 w-6" />
            </button>
          </div>

          {/* Logo */}
          <div className="flex-shrink-0 flex items-center justify-center lg:justify-start w-full lg:w-auto">
            <Link to="/" className="font-serif text-2xl font-bold tracking-widest text-charcoal uppercase">
              GlowCare
            </Link>
          </div>

          {/* Desktop Navigation */}
          <nav className="hidden lg:flex space-x-8">
            <Link to="/" className="text-[11px] uppercase tracking-[0.2em] font-medium text-charcoal border-b border-charcoal pb-1">Home</Link>
            <Link to="/shop?category=skincare" className="text-[11px] uppercase tracking-[0.2em] font-medium text-charcoal hover:text-secondary transition-colors">Skincare</Link>
            <Link to="/shop?category=makeup" className="text-[11px] uppercase tracking-[0.2em] font-medium text-charcoal hover:text-secondary transition-colors">Makeup</Link>
            <Link to="/shop?category=suncare" className="text-[11px] uppercase tracking-[0.2em] font-medium text-charcoal hover:text-secondary transition-colors">Suncare</Link>
            <Link to="/quiz" className="text-[11px] uppercase tracking-[0.2em] font-medium text-charcoal hover:text-secondary transition-colors">Quiz</Link>
          </nav>

          {/* Global Actions */}
          <div className="flex items-center space-x-6 absolute right-4 lg:relative lg:right-0">
            <div className="hidden lg:flex relative items-center border-b border-charcoal/30 pb-1 cursor-pointer">
              <span className="text-[10px] text-gray-500 mr-2 uppercase tracking-widest">Search</span>
              <Search className="h-4 w-4 text-charcoal" />
            </div>
            <div className="flex items-center space-x-5">
              <Link to="/wishlist" className="relative text-charcoal hover:text-secondary transition-colors">
                <Heart className="h-5 w-5" />
                <span className="absolute -top-1 -right-1 bg-secondary text-white text-[8px] font-bold h-3.5 w-3.5 rounded-full flex items-center justify-center">2</span>
              </Link>
              <Link to="/cart" className="relative text-charcoal hover:text-secondary transition-colors">
                <ShoppingBag className="h-5 w-5" />
                <span className="absolute -top-1 -right-1 bg-charcoal text-white text-[8px] font-bold h-3.5 w-3.5 rounded-full flex items-center justify-center">1</span>
              </Link>
              <Link to="/profile" className="hidden lg:flex w-8 h-8 rounded-full bg-primary/20 border border-primary items-center justify-center text-[10px] font-semibold text-primary hover:bg-primary/30 transition-colors">
                JD
              </Link>
            </div>
          </div>
        </div>
      </div>

      {/* Mobile Menu Content (Simplified) */}
      {isMobileMenuOpen && (
        <div className="lg:hidden absolute top-20 left-0 w-full bg-background border-b border-gray-200 py-4 shadow-lg h-screen">
          <div className="flex flex-col space-y-4 px-4">
            <Link to="/shop" onClick={() => setIsMobileMenuOpen(false)} className="text-lg font-medium text-gray-800">Shop All</Link>
            <Link to="/shop?category=skincare" onClick={() => setIsMobileMenuOpen(false)} className="text-lg font-medium text-gray-800">Skincare</Link>
            <Link to="/quiz" onClick={() => setIsMobileMenuOpen(false)} className="text-lg font-medium text-secondary">Skin Quiz</Link>
            <Link to="/login" onClick={() => setIsMobileMenuOpen(false)} className="text-lg font-medium text-gray-600 pt-4 border-t border-gray-100">Login / Register</Link>
          </div>
        </div>
      )}
    </header>
  );
}
