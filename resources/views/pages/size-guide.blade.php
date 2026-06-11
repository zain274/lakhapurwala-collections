@extends('layouts.app')
@section('title', 'Size Guide - MyStore')

@push('styles')
<style>
    .page-hero { background: #e8f0fe; padding: 60px 40px; text-align: center; border-bottom: 2px solid #e0e8f5; }
    .page-hero h1 { font-family: var(--font-display); font-size: 2.8rem; color: var(--black); margin-bottom: 10px; }
    .page-hero p { color: #666; font-size: 0.95rem; }
    .page-body { max-width: 900px; margin: 60px auto; padding: 0 40px; }
    .size-section { margin-bottom: 50px; }
    .size-section h2 { font-family: var(--font-display); font-size: 1.6rem; margin-bottom: 6px; color: #1565c0; }
    .size-section p { color: #888; font-size: 0.875rem; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
    thead tr { background: #1565c0; color: #fff; }
    thead th { padding: 12px 16px; text-align: left; font-size: 0.8rem; letter-spacing: 1px; text-transform: uppercase; }
    tbody tr:nth-child(even) { background: #e8f0fe; }
    tbody td { padding: 12px 16px; font-size: 0.875rem; border-bottom: 1px solid #e0e8f5; }
    .tip-box { background: #fff3e0; border-left: 4px solid #f9a825; padding: 16px 20px; border-radius: 4px; margin-top: 30px; font-size: 0.875rem; color: #555; line-height: 1.8; }
    .tip-box strong { color: #e65100; }
</style>
@endpush

@section('content')
<div class="page-hero">
    <h1>📏 Size Guide</h1>
    <p>Sahi size chunne ke liye neeche chart dekhein</p>
</div>

<div class="page-body">

    <!-- MEN -->
    <div class="size-section">
        <h2>Men's Sizes</h2>
        <p>Inches mein measurements hain</p>
        <table>
            <thead><tr><th>Size</th><th>Chest</th><th>Waist</th><th>Hips</th><th>Length</th></tr></thead>
            <tbody>
                <tr><td>S</td><td>36</td><td>30</td><td>36</td><td>28</td></tr>
                <tr><td>M</td><td>38</td><td>32</td><td>38</td><td>29</td></tr>
                <tr><td>L</td><td>40</td><td>34</td><td>40</td><td>30</td></tr>
                <tr><td>XL</td><td>42</td><td>36</td><td>42</td><td>31</td></tr>
                <tr><td>XXL</td><td>44</td><td>38</td><td>44</td><td>32</td></tr>
            </tbody>
        </table>
    </div>

    <!-- WOMEN -->
    <div class="size-section">
        <h2>Women's Sizes</h2>
        <p>Inches mein measurements hain</p>
        <table>
            <thead><tr><th>Size</th><th>Bust</th><th>Waist</th><th>Hips</th><th>Length</th></tr></thead>
            <tbody>
                <tr><td>S</td><td>34</td><td>28</td><td>36</td><td>54</td></tr>
                <tr><td>M</td><td>36</td><td>30</td><td>38</td><td>55</td></tr>
                <tr><td>L</td><td>38</td><td>32</td><td>40</td><td>56</td></tr>
                <tr><td>XL</td><td>40</td><td>34</td><td>42</td><td>57</td></tr>
                <tr><td>XXL</td><td>42</td><td>36</td><td>44</td><td>58</td></tr>
            </tbody>
        </table>
    </div>

    <!-- KIDS -->
    <div class="size-section">
        <h2>Kids' Sizes</h2>
        <p>Age ke hisaab se size</p>
        <table>
            <thead><tr><th>Size</th><th>Age</th><th>Chest</th><th>Waist</th><th>Height</th></tr></thead>
            <tbody>
                <tr><td>S</td><td>4-5 years</td><td>22</td><td>21</td><td>43</td></tr>
                <tr><td>M</td><td>6-7 years</td><td>24</td><td>22</td><td>47</td></tr>
                <tr><td>L</td><td>8-9 years</td><td>26</td><td>23</td><td>51</td></tr>
                <tr><td>XL</td><td>10-11 years</td><td>28</td><td>24</td><td>55</td></tr>
                <tr><td>XXL</td><td>12-13 years</td><td>30</td><td>25</td><td>59</td></tr>
            </tbody>
        </table>
    </div>

    <div class="tip-box">
        <strong>💡 Tip:</strong> Agar aap do sizes ke beech mein hain to <strong>bada size</strong> lein.<br>
        Doubt ho to WhatsApp karein: <strong>+92 300 123 4567</strong> — hum help karenge!
    </div>

</div>
@endsection