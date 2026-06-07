import { useState } from 'react';
import { Link } from 'react-router-dom';
import { Eye, EyeOff } from 'lucide-react';

export default function Register() {
  const [formData, setFormData] = useState({ name: '', email: '', phone: '', password: '', confirmPassword: '', agree: false });
  const [showPassword, setShowPassword] = useState(false);
  const [error, setError] = useState<any>({});

  const validate = () => {
    const newErrors: any = {};
    if (!formData.name.trim()) newErrors.name = "Full Name is required";
    
    if (!formData.email) {
      newErrors.email = "Email is required";
    } else if (!/\S+@\S+\.\S+/.test(formData.email)) {
      newErrors.email = "Invalid email format";
    }

    if (!formData.phone) newErrors.phone = "Phone number is required";
    else if (!/^\+?[\d\s-]{8,15}$/.test(formData.phone)) newErrors.phone = "Invalid phone format";

    if (!formData.password) newErrors.password = "Password is required";
    else if (formData.password.length < 8) newErrors.password = "Password must be at least 8 characters";

    if (formData.password !== formData.confirmPassword) {
      newErrors.confirmPassword = "Passwords do not match";
    }

    if (!formData.agree) {
      newErrors.agree = "You must agree to the Terms and Conditions";
    }

    setError(newErrors);
    return Object.keys(newErrors).length === 0;
  };

  const handleRegister = (e: React.FormEvent) => {
    e.preventDefault();
    if (validate()) {
      alert("Registration successful! Welcome to GlowCare.");
      window.location.href = '/login';
    }
  };

  const handleChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const { name, value, checked, type } = e.target;
    setFormData(prev => ({ ...prev, [name]: type === 'checkbox' ? checked : value }));
    if (error[name]) setError({ ...error, [name]: '' });
  };

  return (
    <div className="min-h-[80vh] flex items-center justify-center bg-background px-4 py-12">
      <div className="max-w-lg w-full bg-transparent border border-charcoal/10 p-8 md:p-10">
        <div className="text-center mb-10">
          <h1 className="font-serif text-3xl text-charcoal mb-3">Create Account</h1>
          <p className="text-[11px] uppercase tracking-widest text-charcoal/60 font-bold">Join GlowCare for exclusive drops.</p>
        </div>

        <form onSubmit={handleRegister} className="space-y-6">
          <div>
            <label className="block text-[10px] font-bold text-charcoal/50 uppercase tracking-widest mb-1">Full Name</label>
            <input 
              name="name" type="text" value={formData.name} onChange={handleChange}
              className={`w-full py-2 text-[13px] outline-none transition-colors border-b ${error.name ? 'border-[#E8B4B8] bg-[#E8B4B8]/5' : 'border-charcoal/20 focus:border-charcoal bg-transparent text-charcoal placeholder-charcoal/30'}`}
              placeholder="e.g. Jane Doe"
            />
            {error.name && <p className="text-[#E8B4B8] text-[10px] mt-1 uppercase tracking-widest font-bold">{error.name}</p>}
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <label className="block text-[10px] font-bold text-charcoal/50 uppercase tracking-widest mb-1">Email</label>
              <input 
                name="email" type="email" value={formData.email} onChange={handleChange}
                className={`w-full py-2 text-[13px] outline-none transition-colors border-b ${error.email ? 'border-[#E8B4B8] bg-[#E8B4B8]/5' : 'border-charcoal/20 focus:border-charcoal bg-transparent text-charcoal placeholder-charcoal/30'}`}
                placeholder="you@email.com"
              />
              {error.email && <p className="text-[#E8B4B8] text-[10px] mt-1 uppercase tracking-widest font-bold">{error.email}</p>}
            </div>
            <div>
              <label className="block text-[10px] font-bold text-charcoal/50 uppercase tracking-widest mb-1">Phone</label>
              <input 
                name="phone" type="tel" value={formData.phone} onChange={handleChange}
                className={`w-full py-2 text-[13px] outline-none transition-colors border-b ${error.phone ? 'border-[#E8B4B8] bg-[#E8B4B8]/5' : 'border-charcoal/20 focus:border-charcoal bg-transparent text-charcoal placeholder-charcoal/30'}`}
                placeholder="+1 555-0000"
              />
              {error.phone && <p className="text-[#E8B4B8] text-[10px] mt-1 uppercase tracking-widest font-bold">{error.phone}</p>}
            </div>
          </div>

          <div>
            <label className="block text-[10px] font-bold text-charcoal/50 uppercase tracking-widest mb-1">Password</label>
            <div className="relative">
              <input 
                name="password" type={showPassword ? "text" : "password"} value={formData.password} onChange={handleChange}
                className={`w-full py-2 pr-10 text-[13px] outline-none transition-colors border-b ${error.password ? 'border-[#E8B4B8] bg-[#E8B4B8]/5' : 'border-charcoal/20 focus:border-charcoal bg-transparent text-charcoal placeholder-charcoal/30'}`}
                placeholder="Min 8 characters"
              />
              <button type="button" onClick={() => setShowPassword(!showPassword)} className="absolute right-0 top-2 text-charcoal/40 hover:text-charcoal">
                {showPassword ? <EyeOff className="w-4 h-4" /> : <Eye className="w-4 h-4" />}
              </button>
            </div>
            {formData.password.length > 0 && formData.password.length < 8 && !error.password && (
               <p className="text-[#E8B4B8] text-[10px] mt-1 uppercase tracking-widest font-bold">Weak password.</p>
            )}
            {error.password && <p className="text-[#E8B4B8] text-[10px] mt-1 uppercase tracking-widest font-bold">{error.password}</p>}
          </div>

          <div>
            <label className="block text-[10px] font-bold text-charcoal/50 uppercase tracking-widest mb-1">Confirm Password</label>
            <input 
              name="confirmPassword" type={showPassword ? "text" : "password"} value={formData.confirmPassword} onChange={handleChange}
              className={`w-full py-2 text-[13px] outline-none transition-colors border-b ${error.confirmPassword ? 'border-[#E8B4B8] bg-[#E8B4B8]/5' : 'border-charcoal/20 focus:border-charcoal bg-transparent text-charcoal placeholder-charcoal/30'}`}
              placeholder="Re-enter password"
            />
            {error.confirmPassword && <p className="text-[#E8B4B8] text-[10px] mt-1 uppercase tracking-widest font-bold">{error.confirmPassword}</p>}
          </div>

          <div className="pt-2">
            <label className="flex items-start">
              <input type="checkbox" name="agree" checked={formData.agree} onChange={handleChange} className="mt-1 mr-3 accent-charcoal" />
              <span className="text-[11px] text-charcoal/60 leading-relaxed uppercase tracking-widest font-bold">I agree to the <a href="#" className="border-b border-charcoal/30 hover:border-charcoal hover:text-charcoal transition-colors">Terms</a> and <a href="#" className="border-b border-charcoal/30 hover:border-charcoal hover:text-charcoal transition-colors">Privacy Policy</a>.</span>
            </label>
            {error.agree && <p className="text-[#E8B4B8] text-[10px] mt-1 uppercase tracking-widest font-bold ml-7">{error.agree}</p>}
          </div>

          <button type="submit" className="w-full bg-charcoal text-white font-bold py-4 text-[10px] uppercase tracking-widest mt-6 hover:bg-black transition-colors shadow-md">
            Create Account
          </button>
        </form>

        <div className="mt-8 text-center text-[10px] uppercase font-bold tracking-widest text-charcoal/50">
          Already have an account? <Link to="/login" className="text-charcoal transition-colors border-b border-charcoal/30 ml-2 hover:border-charcoal hover:text-secondary pb-0.5">Sign in</Link>
        </div>
      </div>
    </div>
  );
}
