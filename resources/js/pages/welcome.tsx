import React, { useState, useEffect } from 'react';
import { router } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';

interface Perum {
    id_perum: number;
    nama_perum: string;
    foto_perum?: string;
    alamat: string;
    selling_point?: string;
    units: Array<{
        id_unit: number;
        nomor: string;
        type: string;
        harga: number;
        kamar_tidur: number;
        kamar_mandi: number;
        luas_tanah: number;
        luas_bangun: number;
    }>;
}

interface Agent {
    id_agen: number;
    nama_agen: string;
    foto_agen?: string;
    email: string;
    no_hp: string;
}

interface Stats {
    total_complexes: number;
    available_units: number;
    total_agents: number;
    active_reservations: number;
}

interface Props {
    perums: Perum[];
    agents: Agent[];
    stats: Stats;
    [key: string]: unknown;
}

export default function Welcome({ perums, agents, stats }: Props) {
    const [currentSlide, setCurrentSlide] = useState(0);
    const [isLoading, setIsLoading] = useState(false);

    // Auto-slide for hero section
    useEffect(() => {
        const interval = setInterval(() => {
            setCurrentSlide((prev) => (prev + 1) % perums.length);
        }, 5000);
        return () => clearInterval(interval);
    }, [perums.length]);

    const formatPrice = (price: number) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0,
        }).format(price);
    };

    const handleViewComplex = (perumId: number) => {
        setIsLoading(true);
        router.get(route('housing.show', perumId));
    };

    return (
        <div className="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900">
            {/* Navigation */}
            <nav className="fixed top-0 w-full z-50 bg-black/20 backdrop-blur-lg border-b border-white/10">
                <div className="container mx-auto px-6 py-4">
                    <div className="flex items-center justify-between">
                        <div className="flex items-center space-x-2">
                            <div className="w-8 h-8 bg-gradient-to-r from-blue-400 to-purple-500 rounded-lg flex items-center justify-center">
                                <span className="text-white font-bold text-lg">🏠</span>
                            </div>
                            <span className="text-white font-bold text-xl">HouseSpace</span>
                        </div>
                        <div className="flex items-center space-x-4">
                            <Button variant="ghost" className="text-white hover:bg-white/10">
                                Login
                            </Button>
                            <Button className="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700">
                                Register
                            </Button>
                        </div>
                    </div>
                </div>
            </nav>

            {/* Hero Section */}
            <section className="relative pt-20 pb-32 overflow-hidden">
                <div className="absolute inset-0 bg-gradient-to-r from-black/50 to-transparent z-10"></div>
                
                {/* Animated Background */}
                <div className="absolute inset-0">
                    <div className="absolute inset-0 bg-gradient-to-br from-blue-600/20 via-purple-600/20 to-pink-600/20 animate-pulse"></div>
                    <div className="absolute top-1/4 left-1/4 w-72 h-72 bg-blue-500/10 rounded-full blur-3xl animate-bounce delay-1000"></div>
                    <div className="absolute bottom-1/4 right-1/4 w-96 h-96 bg-purple-500/10 rounded-full blur-3xl animate-bounce delay-2000"></div>
                </div>

                <div className="container mx-auto px-6 relative z-20">
                    <div className="grid lg:grid-cols-2 gap-12 items-center">
                        <div className="text-white space-y-8">
                            <div className="space-y-4">
                                <h1 className="text-5xl lg:text-7xl font-bold leading-tight">
                                    🏡 Future of{' '}
                                    <span className="bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">
                                        Housing
                                    </span>
                                </h1>
                                <p className="text-xl text-blue-100 leading-relaxed max-w-lg">
                                    Discover your dream home with our revolutionary housing reservation system. 
                                    Advanced booking, smart agents, and seamless experiences await.
                                </p>
                            </div>

                            {/* Stats Grid */}
                            <div className="grid grid-cols-2 gap-4">
                                <div className="bg-white/10 backdrop-blur-lg rounded-xl p-4 border border-white/20">
                                    <div className="text-2xl font-bold text-blue-300">{stats.total_complexes}+</div>
                                    <div className="text-sm text-blue-100">Housing Complexes</div>
                                </div>
                                <div className="bg-white/10 backdrop-blur-lg rounded-xl p-4 border border-white/20">
                                    <div className="text-2xl font-bold text-purple-300">{stats.available_units}+</div>
                                    <div className="text-sm text-purple-100">Available Units</div>
                                </div>
                                <div className="bg-white/10 backdrop-blur-lg rounded-xl p-4 border border-white/20">
                                    <div className="text-2xl font-bold text-green-300">{stats.total_agents}+</div>
                                    <div className="text-sm text-green-100">Expert Agents</div>
                                </div>
                                <div className="bg-white/10 backdrop-blur-lg rounded-xl p-4 border border-white/20">
                                    <div className="text-2xl font-bold text-yellow-300">{stats.active_reservations}+</div>
                                    <div className="text-sm text-yellow-100">Active Bookings</div>
                                </div>
                            </div>

                            <div className="flex space-x-4">
                                <Button size="lg" className="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 px-8 py-4 text-lg">
                                    🚀 Explore Properties
                                </Button>
                                <Button size="lg" variant="outline" className="border-white/30 text-white hover:bg-white/10 px-8 py-4 text-lg">
                                    📞 Contact Agent
                                </Button>
                            </div>
                        </div>

                        {/* Featured Property Carousel */}
                        <div className="relative">
                            <div className="bg-white/10 backdrop-blur-lg rounded-2xl border border-white/20 overflow-hidden">
                                {perums.length > 0 && (
                                    <div className="p-6">
                                        <div className="aspect-video bg-gradient-to-br from-blue-100 to-purple-100 rounded-xl mb-4 flex items-center justify-center">
                                            <div className="text-6xl">🏘️</div>
                                        </div>
                                        <h3 className="text-xl font-bold text-white mb-2">
                                            {perums[currentSlide]?.nama_perum}
                                        </h3>
                                        <p className="text-blue-100 text-sm mb-4">
                                            📍 {perums[currentSlide]?.alamat}
                                        </p>
                                        {perums[currentSlide]?.units && perums[currentSlide].units.length > 0 && (
                                            <div className="space-y-2">
                                                <div className="text-sm text-blue-200">Starting from:</div>
                                                <div className="text-2xl font-bold text-white">
                                                    {formatPrice(perums[currentSlide].units[0].harga)}
                                                </div>
                                            </div>
                                        )}
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {/* Features Section */}
            <section className="py-20 bg-black/20">
                <div className="container mx-auto px-6">
                    <div className="text-center mb-16">
                        <h2 className="text-4xl font-bold text-white mb-4">
                            ✨ Why Choose HouseSpace?
                        </h2>
                        <p className="text-xl text-blue-100 max-w-2xl mx-auto">
                            Experience the future of property booking with cutting-edge technology and personalized service
                        </p>
                    </div>

                    <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                        {[
                            {
                                icon: '⚡',
                                title: 'Instant Booking',
                                description: 'Reserve your dream home in minutes with our advanced scheduling system'
                            },
                            {
                                icon: '🤖',
                                title: 'AI-Powered Matching',
                                description: 'Smart algorithms match you with the perfect property and agent'
                            },
                            {
                                icon: '🔒',
                                title: 'Secure Transactions',
                                description: 'Bank-level security ensures your data and payments are protected'
                            },
                            {
                                icon: '📱',
                                title: 'Real-time Updates',
                                description: 'Get instant notifications about your reservations and bookings'
                            }
                        ].map((feature, index) => (
                            <Card key={index} className="bg-white/10 backdrop-blur-lg border-white/20 hover:bg-white/20 transition-all duration-300">
                                <CardHeader className="text-center">
                                    <div className="text-4xl mb-4">{feature.icon}</div>
                                    <CardTitle className="text-white">{feature.title}</CardTitle>
                                </CardHeader>
                                <CardContent>
                                    <CardDescription className="text-blue-100 text-center">
                                        {feature.description}
                                    </CardDescription>
                                </CardContent>
                            </Card>
                        ))}
                    </div>
                </div>
            </section>

            {/* Properties Section */}
            <section className="py-20">
                <div className="container mx-auto px-6">
                    <div className="text-center mb-16">
                        <h2 className="text-4xl font-bold text-white mb-4">
                            🏘️ Featured Properties
                        </h2>
                        <p className="text-xl text-blue-100">
                            Discover premium housing complexes with modern amenities
                        </p>
                    </div>

                    <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        {perums.slice(0, 6).map((perum) => (
                            <Card key={perum.id_perum} className="bg-white/10 backdrop-blur-lg border-white/20 hover:bg-white/20 transition-all duration-300 hover:scale-105">
                                <CardHeader>
                                    <div className="aspect-video bg-gradient-to-br from-blue-100 to-purple-100 rounded-lg mb-4 flex items-center justify-center">
                                        <div className="text-4xl">🏠</div>
                                    </div>
                                    <CardTitle className="text-white">{perum.nama_perum}</CardTitle>
                                    <CardDescription className="text-blue-100">
                                        📍 {perum.alamat}
                                    </CardDescription>
                                </CardHeader>
                                <CardContent className="space-y-4">
                                    {perum.selling_point && (
                                        <p className="text-sm text-blue-200">{perum.selling_point}</p>
                                    )}
                                    
                                    {perum.units && perum.units.length > 0 && (
                                        <div className="space-y-2">
                                            <div className="flex justify-between items-center">
                                                <span className="text-sm text-blue-200">Available Units:</span>
                                                <Badge variant="secondary" className="bg-blue-500/20 text-blue-200">
                                                    {perum.units.length}+
                                                </Badge>
                                            </div>
                                            <div className="text-lg font-bold text-white">
                                                From {formatPrice(Math.min(...perum.units.map(u => u.harga)))}
                                            </div>
                                        </div>
                                    )}
                                    
                                    <Button 
                                        onClick={() => handleViewComplex(perum.id_perum)}
                                        disabled={isLoading}
                                        className="w-full bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700"
                                    >
                                        {isLoading ? '⏳ Loading...' : '👁️ View Details'}
                                    </Button>
                                </CardContent>
                            </Card>
                        ))}
                    </div>
                </div>
            </section>

            {/* Agents Section */}
            <section className="py-20 bg-black/20">
                <div className="container mx-auto px-6">
                    <div className="text-center mb-16">
                        <h2 className="text-4xl font-bold text-white mb-4">
                            👥 Meet Our Expert Agents
                        </h2>
                        <p className="text-xl text-blue-100">
                            Professional agents ready to help you find your perfect home
                        </p>
                    </div>

                    <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                        {agents.slice(0, 8).map((agent) => (
                            <Card key={agent.id_agen} className="bg-white/10 backdrop-blur-lg border-white/20 hover:bg-white/20 transition-all duration-300">
                                <CardHeader className="text-center">
                                    <div className="w-20 h-20 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full mx-auto mb-4 flex items-center justify-center">
                                        <span className="text-2xl">👨‍💼</span>
                                    </div>
                                    <CardTitle className="text-white text-lg">{agent.nama_agen}</CardTitle>
                                    <CardDescription className="text-blue-100">
                                        📧 {agent.email}
                                    </CardDescription>
                                </CardHeader>
                                <CardContent className="text-center">
                                    <div className="text-sm text-blue-200 mb-4">
                                        📱 {agent.no_hp}
                                    </div>
                                    <Button size="sm" variant="outline" className="w-full border-white/30 text-white hover:bg-white/10">
                                        💬 Contact
                                    </Button>
                                </CardContent>
                            </Card>
                        ))}
                    </div>
                </div>
            </section>

            {/* CTA Section */}
            <section className="py-20">
                <div className="container mx-auto px-6">
                    <div className="bg-gradient-to-r from-blue-600/20 to-purple-600/20 backdrop-blur-lg rounded-3xl border border-white/20 p-12 text-center">
                        <h2 className="text-4xl font-bold text-white mb-6">
                            🚀 Ready to Find Your Dream Home?
                        </h2>
                        <p className="text-xl text-blue-100 mb-8 max-w-2xl mx-auto">
                            Join thousands of satisfied customers who have found their perfect homes through our platform. 
                            Start your journey today!
                        </p>
                        <div className="flex flex-col sm:flex-row gap-4 justify-center">
                            <Button size="lg" className="bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700 px-12 py-4 text-lg">
                                🎯 Start Your Search
                            </Button>
                            <Button size="lg" variant="outline" className="border-white/30 text-white hover:bg-white/10 px-12 py-4 text-lg">
                                📞 Schedule Consultation
                            </Button>
                        </div>
                    </div>
                </div>
            </section>

            {/* Footer */}
            <footer className="py-12 bg-black/40 border-t border-white/10">
                <div className="container mx-auto px-6">
                    <div className="text-center">
                        <div className="flex items-center justify-center space-x-2 mb-4">
                            <div className="w-8 h-8 bg-gradient-to-r from-blue-400 to-purple-500 rounded-lg flex items-center justify-center">
                                <span className="text-white font-bold text-lg">🏠</span>
                            </div>
                            <span className="text-white font-bold text-xl">HouseSpace</span>
                        </div>
                        <p className="text-blue-100 mb-4">
                            The future of housing reservations is here. Experience seamless property booking today.
                        </p>
                        <div className="text-sm text-blue-200">
                            © 2024 HouseSpace. Built with ❤️ for modern living.
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    );
}