import { useState } from 'react';
import { Link } from 'react-router-dom';
import { Eye, EyeOff } from 'lucide-react';

export default function Login() {
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [showPassword, setShowPassword] = useState(false);
  const [error, setError] = useState<{ email?: string; password?: string; form?: string }>({});

  const validate = () => {
    const newErrors: any = {};
    if (!email) {
      newErrors.email = "Email is required";
    } else if (!/\S+@\S+\.\S+/.test(email)) {
      newErrors.email = "Invalid email format";
    }

    if (!password) {
      newErrors.password = "Password is required";
    }

    setError(newErrors);
    return Object.keys(newErrors).length === 0;
  };

  const handleLogin = (e: React.FormEvent) => {
    e.preventDefault();
    if (validate()) {
      // Mock login failure to show form error
      if (email === 'fail@example.com') {
        setError({ form: "Invalid credentials. Please try again." });
      } else {
        alert("Login successful!");
        window.location.href = '/profile';
      }
    }
  };

  return (
    <div className="min-h-[80vh] flex items-center justify-center bg-background px-4 py-12">
      <div className="max-w-md w-full bg-transparent border border-charcoal/10 p-8 md:p-10">
        <div className="text-center mb-10">
          <h1 className="font-serif text-3xl text-charcoal mb-3">Welcome Back</h1>
          <p className="text-[11px] uppercase tracking-widest text-charcoal/60 font-bold">Sign in to your GlowCare account.</p>
        </div>

        {error.form && (
          <div className="mb-6 p-3 bg-[#E8B4B8]/10 text-[#E8B4B8] text-[11px] uppercase font-bold tracking-widest border border-[#E8B4B8]/30 text-center">
            {error.form}
          </div>
        )}

        <form onSubmit={handleLogin} className="space-y-6">
          <div className="input-group">
            <input 
              type="text" 
              id="email"
              value={email}
              onChange={(e) => { setEmail(e.target.value); setError({...error, email: ''}); }}
              className="input-floating"
              placeholder=" "
            />
            <label htmlFor="email" className="label-floating">Email Address</label>
            {error.email && <p className="text-[#E8B4B8] text-[10px] mt-1 uppercase tracking-widest font-bold absolute">{error.email}</p>}
          </div>

          <div className="input-group mt-8">
            <div className="flex justify-end absolute right-0 -top-6">
               <a href="#" className="text-[10px] font-bold text-charcoal/40 hover:text-charcoal uppercase tracking-widest transition-colors z-10 relative">Forgot password?</a>
            </div>
            <div className="relative">
              <input 
                type={showPassword ? "text" : "password"}
                id="password"
                value={password}
                onChange={(e) => { setPassword(e.target.value); setError({...error, password: ''}); }}
                className="input-floating pr-10"
                placeholder=" "
              />
              <label htmlFor="password" className="label-floating">Password</label>
              <button 
                type="button"
                onClick={() => setShowPassword(!showPassword)}
                className="absolute right-0 top-3 text-charcoal/40 hover:text-charcoal z-10"
              >
                {showPassword ? <EyeOff className="w-4 h-4" /> : <Eye className="w-4 h-4" />}
              </button>
            </div>
            {error.password && <p className="text-[#E8B4B8] text-[10px] mt-1 uppercase tracking-widest font-bold absolute">{error.password}</p>}
          </div>

          <button type="submit" className="btn-premium w-full py-4 mt-8">
            Sign In
          </button>
        </form>

        <div className="mt-8 text-center text-[10px] uppercase font-bold tracking-widest text-charcoal/50">
          Don't have an account? <Link to="/register" className="text-charcoal transition-colors border-b border-charcoal/30 ml-2 hover:border-charcoal hover:text-secondary pb-0.5">Create one</Link>
        </div>
      </div>
    </div>
  );
}
