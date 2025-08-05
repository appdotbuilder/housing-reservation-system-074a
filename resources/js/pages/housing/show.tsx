import React, { useState, useEffect, useCallback } from 'react';
import { router } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle, DialogTrigger } from '@/components/ui/dialog';


interface Unit {
    id_unit: number;
    nomor: string;
    type: string;
    harga: number;
    kamar_tidur: number;
    kamar_mandi: number;
    luas_tanah: number;
    luas_bangun: number;
    status_unit: string;
    deskripsi?: string;
    blok: {
        nama_blok: string;
    };
}

interface Perum {
    id_perum: number;
    nama_perum: string;
    foto_perum?: string;
    alamat: string;
    maps?: string;
    selling_point?: string;
    pembayaran?: string;
    legalitas: string;
    units: Unit[];
}

interface Agent {
    id_agen: number;
    nama_agen: string;
    foto_agen?: string;
    email: string;
    no_hp: string;
}

interface Props {
    perum: Perum;
    agents: Agent[];
    [key: string]: unknown;
}

export default function HousingShow({ perum, agents }: Props) {
    const [selectedUnit, setSelectedUnit] = useState<Unit | null>(null);
    const [selectedAgent, setSelectedAgent] = useState<string>('');
    const [reservationDate, setReservationDate] = useState<string>('');
    const [availableSlots, setAvailableSlots] = useState<string[]>([]);
    const [selectedTime, setSelectedTime] = useState<string>('');
    const [isLoadingSlots, setIsLoadingSlots] = useState(false);
    const [clientInfo, setClientInfo] = useState({
        name: '',
        email: '',
        phone: ''
    });
    const [isSubmitting, setIsSubmitting] = useState(false);
    const [filterType, setFilterType] = useState<string>('all');
    const [priceRange, setPriceRange] = useState<string>('all');

    const formatPrice = (price: number) => {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0,
        }).format(price);
    };

    const getMinDate = () => {
        const today = new Date();
        return today.toISOString().split('T')[0];
    };

    const fetchAvailableSlots = useCallback(async () => {
        if (!selectedUnit || !selectedAgent || !reservationDate) return;

        setIsLoadingSlots(true);
        try {
            const response = await fetch('/api/available-time-slots', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({
                    unit_id: selectedUnit.id_unit,
                    agent_id: selectedAgent,
                    date: reservationDate
                })
            });
            
            const data = await response.json();
            setAvailableSlots(data.slots || []);
        } catch (error) {
            console.error('Error fetching slots:', error);
            setAvailableSlots([]);
        } finally {
            setIsLoadingSlots(false);
        }
    }, [selectedUnit, selectedAgent, reservationDate]);

    useEffect(() => {
        fetchAvailableSlots();
    }, [fetchAvailableSlots]);

    const handleReservation = async () => {
        if (!selectedUnit || !selectedAgent || !reservationDate || !selectedTime || !clientInfo.name || !clientInfo.email || !clientInfo.phone) {
            alert('Please fill in all required fields');
            return;
        }

        setIsSubmitting(true);
        try {
            router.post('/housing/reserve', {
                unit_id: selectedUnit.id_unit,
                agent_id: selectedAgent,
                client_name: clientInfo.name,
                client_email: clientInfo.email,
                client_phone: clientInfo.phone,
                reservation_date: reservationDate,
                reservation_time: selectedTime
            });
        } catch (error) {
            console.error('Error making reservation:', error);
        } finally {
            setIsSubmitting(false);
        }
    };

    const filteredUnits = perum.units.filter(unit => {
        if (unit.status_unit !== 'tersedia') return false;
        
        if (filterType !== 'all' && unit.type !== filterType) return false;
        
        if (priceRange !== 'all') {
            const price = unit.harga;
            switch (priceRange) {
                case 'under-500m':
                    if (price >= 500000000) return false;
                    break;
                case '500m-1b':
                    if (price < 500000000 || price >= 1000000000) return false;
                    break;
                case 'over-1b':
                    if (price < 1000000000) return false;
                    break;
            }
        }
        
        return true;
    });

    const uniqueTypes = [...new Set(perum.units.map(unit => unit.type))];

    return (
        <div className="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900">
            {/* Navigation */}
            <nav className="fixed top-0 w-full z-50 bg-black/20 backdrop-blur-lg border-b border-white/10">
                <div className="container mx-auto px-6 py-4">
                    <div className="flex items-center justify-between">
                        <Button
                            variant="ghost"
                            onClick={() => router.get('/')}
                            className="text-white hover:bg-white/10"
                        >
                            ← Back to Home
                        </Button>
                        <div className="flex items-center space-x-2">
                            <div className="w-8 h-8 bg-gradient-to-r from-blue-400 to-purple-500 rounded-lg flex items-center justify-center">
                                <span className="text-white font-bold text-lg">🏠</span>
                            </div>
                            <span className="text-white font-bold text-xl">HouseSpace</span>
                        </div>
                    </div>
                </div>
            </nav>

            <div className="pt-20">
                {/* Header Section */}
                <section className="py-12 bg-black/20">
                    <div className="container mx-auto px-6">
                        <div className="grid md:grid-cols-2 gap-8 items-center">
                            <div className="text-white space-y-6">
                                <div>
                                    <h1 className="text-4xl font-bold mb-4">
                                        🏘️ {perum.nama_perum}
                                    </h1>
                                    <p className="text-blue-100 text-lg mb-4">
                                        📍 {perum.alamat}
                                    </p>
                                    <Badge className="bg-green-500/20 text-green-200 border-green-500/30">
                                        ✅ {perum.legalitas}
                                    </Badge>
                                </div>

                                {perum.selling_point && (
                                    <div className="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">
                                        <h3 className="text-lg font-semibold mb-3">✨ Key Features</h3>
                                        <p className="text-blue-100">{perum.selling_point}</p>
                                    </div>
                                )}

                                {perum.pembayaran && (
                                    <div className="bg-white/10 backdrop-blur-lg rounded-xl p-6 border border-white/20">
                                        <h3 className="text-lg font-semibold mb-3">💳 Payment Options</h3>
                                        <p className="text-blue-100">{perum.pembayaran}</p>
                                    </div>
                                )}
                            </div>

                            <div className="bg-white/10 backdrop-blur-lg rounded-2xl border border-white/20 p-8">
                                <div className="aspect-video bg-gradient-to-br from-blue-100 to-purple-100 rounded-xl mb-6 flex items-center justify-center">
                                    <div className="text-6xl">🏘️</div>
                                </div>
                                
                                <div className="grid grid-cols-2 gap-4">
                                    <div className="text-center">
                                        <div className="text-2xl font-bold text-blue-300">{perum.units.length}</div>
                                        <div className="text-sm text-blue-100">Total Units</div>
                                    </div>
                                    <div className="text-center">
                                        <div className="text-2xl font-bold text-green-300">{filteredUnits.length}</div>
                                        <div className="text-sm text-green-100">Available</div>
                                    </div>
                                    <div className="text-center">
                                        <div className="text-2xl font-bold text-purple-300">{uniqueTypes.length}</div>
                                        <div className="text-sm text-purple-100">Unit Types</div>
                                    </div>
                                    <div className="text-center">
                                        <div className="text-2xl font-bold text-yellow-300">{agents.length}</div>
                                        <div className="text-sm text-yellow-100">Agents</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {/* Filters */}
                <section className="py-8">
                    <div className="container mx-auto px-6">
                        <div className="bg-white/10 backdrop-blur-lg rounded-xl border border-white/20 p-6">
                            <h3 className="text-white font-semibold mb-4">🔍 Filter Units</h3>
                            <div className="grid md:grid-cols-3 gap-4">
                                <div className="space-y-2">
                                    <Label className="text-white">Unit Type</Label>
                                    <Select value={filterType} onValueChange={setFilterType}>
                                        <SelectTrigger className="bg-white/10 border-white/20 text-white">
                                            <SelectValue placeholder="All Types" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="all">All Types</SelectItem>
                                            {uniqueTypes.map((type) => (
                                                <SelectItem key={type} value={type}>{type}</SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                </div>

                                <div className="space-y-2">
                                    <Label className="text-white">Price Range</Label>
                                    <Select value={priceRange} onValueChange={setPriceRange}>
                                        <SelectTrigger className="bg-white/10 border-white/20 text-white">
                                            <SelectValue placeholder="All Prices" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="all">All Prices</SelectItem>
                                            <SelectItem value="under-500m">Under IDR 500M</SelectItem>
                                            <SelectItem value="500m-1b">IDR 500M - 1B</SelectItem>
                                            <SelectItem value="over-1b">Over IDR 1B</SelectItem>
                                        </SelectContent>
                                    </Select>
                                </div>

                                <div className="flex items-end">
                                    <Button
                                        onClick={() => {
                                            setFilterType('all');
                                            setPriceRange('all');
                                        }}
                                        variant="outline"
                                        className="w-full border-white/30 text-white hover:bg-white/10"
                                    >
                                        🔄 Reset Filters
                                    </Button>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                {/* Units Grid */}
                <section className="py-8">
                    <div className="container mx-auto px-6">
                        <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                            {filteredUnits.map((unit) => (
                                <Card key={unit.id_unit} className="bg-white/10 backdrop-blur-lg border-white/20 hover:bg-white/20 transition-all duration-300 hover:scale-105">
                                    <CardHeader>
                                        <div className="aspect-video bg-gradient-to-br from-blue-100 to-purple-100 rounded-lg mb-4 flex items-center justify-center">
                                            <div className="text-4xl">🏠</div>
                                        </div>
                                        <div className="flex justify-between items-start">
                                            <div>
                                                <CardTitle className="text-white">Unit {unit.nomor}</CardTitle>
                                                <CardDescription className="text-blue-100">
                                                    📍 Block {unit.blok.nama_blok} • {unit.type}
                                                </CardDescription>
                                            </div>
                                            <Badge className="bg-green-500/20 text-green-200 border-green-500/30">
                                                Available
                                            </Badge>
                                        </div>
                                    </CardHeader>
                                    <CardContent className="space-y-4">
                                        <div className="grid grid-cols-2 gap-4 text-sm">
                                            <div className="text-blue-200">
                                                🏠 {unit.luas_bangun}m² Building
                                            </div>
                                            <div className="text-blue-200">
                                                🌿 {unit.luas_tanah}m² Land
                                            </div>
                                            <div className="text-blue-200">
                                                🛏️ {unit.kamar_tidur} Bedrooms
                                            </div>
                                            <div className="text-blue-200">
                                                🚿 {unit.kamar_mandi} Bathrooms
                                            </div>
                                        </div>

                                        {unit.deskripsi && (
                                            <p className="text-sm text-blue-200">{unit.deskripsi}</p>
                                        )}

                                        <div className="border-t border-white/20 pt-4">
                                            <div className="text-2xl font-bold text-white mb-4">
                                                {formatPrice(unit.harga)}
                                            </div>
                                            
                                            <Dialog>
                                                <DialogTrigger asChild>
                                                    <Button 
                                                        onClick={() => setSelectedUnit(unit)}
                                                        className="w-full bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700"
                                                    >
                                                        📅 Reserve Now
                                                    </Button>
                                                </DialogTrigger>
                                                <DialogContent className="max-w-2xl">
                                                    <DialogHeader>
                                                        <DialogTitle>🏠 Reserve Unit {selectedUnit?.nomor}</DialogTitle>
                                                        <DialogDescription>
                                                            Fill in the details below to make a reservation
                                                        </DialogDescription>
                                                    </DialogHeader>

                                                    <div className="space-y-6">
                                                        {/* Client Information */}
                                                        <div className="space-y-4">
                                                            <h4 className="font-semibold">👤 Your Information</h4>
                                                            <div className="grid md:grid-cols-2 gap-4">
                                                                <div className="space-y-2">
                                                                    <Label htmlFor="name">Full Name *</Label>
                                                                    <Input
                                                                        id="name"
                                                                        value={clientInfo.name}
                                                                        onChange={(e) => setClientInfo(prev => ({ ...prev, name: e.target.value }))}
                                                                        placeholder="Enter your full name"
                                                                    />
                                                                </div>
                                                                <div className="space-y-2">
                                                                    <Label htmlFor="email">Email *</Label>
                                                                    <Input
                                                                        id="email"
                                                                        type="email"
                                                                        value={clientInfo.email}
                                                                        onChange={(e) => setClientInfo(prev => ({ ...prev, email: e.target.value }))}
                                                                        placeholder="Enter your email"
                                                                    />
                                                                </div>
                                                            </div>
                                                            <div className="space-y-2">
                                                                <Label htmlFor="phone">Phone Number *</Label>
                                                                <Input
                                                                    id="phone"
                                                                    value={clientInfo.phone}
                                                                    onChange={(e) => setClientInfo(prev => ({ ...prev, phone: e.target.value }))}
                                                                    placeholder="Enter your phone number"
                                                                />
                                                            </div>
                                                        </div>

                                                        {/* Agent Selection */}
                                                        <div className="space-y-4">
                                                            <h4 className="font-semibold">👨‍💼 Select Agent</h4>
                                                            <Select value={selectedAgent} onValueChange={setSelectedAgent}>
                                                                <SelectTrigger>
                                                                    <SelectValue placeholder="Choose an agent" />
                                                                </SelectTrigger>
                                                                <SelectContent>
                                                                    {agents.map((agent) => (
                                                                        <SelectItem key={agent.id_agen} value={agent.id_agen.toString()}>
                                                                            {agent.nama_agen} - {agent.email}
                                                                        </SelectItem>
                                                                    ))}
                                                                </SelectContent>
                                                            </Select>
                                                        </div>

                                                        {/* Date and Time Selection */}
                                                        <div className="space-y-4">
                                                            <h4 className="font-semibold">📅 Select Date & Time</h4>
                                                            <div className="space-y-2">
                                                                <Label htmlFor="date">Reservation Date *</Label>
                                                                <Input
                                                                    id="date"
                                                                    type="date"
                                                                    min={getMinDate()}
                                                                    value={reservationDate}
                                                                    onChange={(e) => setReservationDate(e.target.value)}
                                                                />
                                                            </div>

                                                            {availableSlots.length > 0 && (
                                                                <div className="space-y-2">
                                                                    <Label>Available Time Slots</Label>
                                                                    <div className="grid grid-cols-4 gap-2">
                                                                        {availableSlots.map((slot) => (
                                                                            <Button
                                                                                key={slot}
                                                                                variant={selectedTime === slot ? "default" : "outline"}
                                                                                size="sm"
                                                                                onClick={() => setSelectedTime(slot)}
                                                                                className="text-xs"
                                                                            >
                                                                                {slot}
                                                                            </Button>
                                                                        ))}
                                                                    </div>
                                                                </div>
                                                            )}

                                                            {isLoadingSlots && (
                                                                <div className="text-center py-4">
                                                                    <div className="text-sm text-gray-500">⏳ Loading available time slots...</div>
                                                                </div>
                                                            )}

                                                            {selectedAgent && reservationDate && availableSlots.length === 0 && !isLoadingSlots && (
                                                                <div className="text-center py-4">
                                                                    <div className="text-sm text-red-500">❌ No available time slots for this date</div>
                                                                </div>
                                                            )}
                                                        </div>

                                                        <Button
                                                            onClick={handleReservation}
                                                            disabled={isSubmitting || !selectedTime || !clientInfo.name || !clientInfo.email || !clientInfo.phone}
                                                            className="w-full bg-gradient-to-r from-blue-500 to-purple-600 hover:from-blue-600 hover:to-purple-700"
                                                        >
                                                            {isSubmitting ? '⏳ Creating Reservation...' : '✅ Confirm Reservation'}
                                                        </Button>
                                                    </div>
                                                </DialogContent>
                                            </Dialog>
                                        </div>
                                    </CardContent>
                                </Card>
                            ))}
                        </div>

                        {filteredUnits.length === 0 && (
                            <div className="text-center py-12">
                                <div className="text-4xl mb-4">😔</div>
                                <div className="text-xl text-white mb-2">No units found</div>
                                <div className="text-blue-100">Try adjusting your filters to see more options</div>
                            </div>
                        )}
                    </div>
                </section>
            </div>
        </div>
    );
}