<style>

body {
    margin: 0;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    background: #f9fafb;
    color: #2c2c2c;
}

a {
    text-decoration: none;
}


.dashboard-container {
    min-height: 100vh;
    padding: 32px;
    box-sizing: border-box;
}

.dashboard-card {
    max-width: 1400px;
    margin: 0 auto;
}


.dashboard-header {
    background: linear-gradient(135deg, #F4A261, #E76F51);
    color: #fff;
    padding: 32px;
    border-radius: 16px;
    margin-bottom: 26px;
}

.dashboard-header h1 {
    margin: 0;
    font-size: 30px;
    font-weight: 700;
}

.dashboard-header p {
    margin-top: 6px;
    opacity: 0.95;
}


.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 18px;
}


.card {
    background: #fff;
    border-radius: 16px;
    padding: 18px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.06);
    transition: all .25s ease;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 45px rgba(0,0,0,0.1);
}

.stat-card .meta {
    display: flex;
    gap: 14px;
    align-items: center;
}

.stat-card .icon {
    width: 50px;
    height: 50px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    background: #FFF1E6;
    color: #F4A261;
}

.big {
    font-size: 30px;
    font-weight: 700;
}

.tombol {
    padding: 7px 16px;
    border-radius: 10px;
    background: #eee;
    color: #333;
    font-size: 13px;
    border: none;
    cursor: pointer;
    transition: all .2s ease;
}

.tombol.small {
    font-size: 12px;
}

.tombol:hover {
    background: #F4A261;
    color: #fff;
}

.tombol.primary {
    background: #F4A261;
    color: #fff;
}

.tombol.primary:hover {
    background: #E76F51;
}

.recent-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 18px;
}

.recent-grid ul {
    padding-left: 18px;
}

.recent-grid li {
    margin-bottom: 6px;
}

#antrianModal {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.55);
    z-index: 2000;
    align-items: center;
    justify-content: center;
}

#antrianModal > div {
    width: 95%;
    max-width: 620px;
    border-radius: 16px;
    animation: fadeUp .25s ease;
}

@keyframes fadeUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.form-control {
    width: 100%;
    padding: 9px 12px;
    border-radius: 10px;
    border: 1px solid #ddd;
    transition: border .2s ease, box-shadow .2s ease;
}

.form-control:focus {
    outline: none;
    border-color: #F4A261;
    box-shadow: 0 0 0 3px rgba(244,162,97,.25);
}

.muted {
    color: #999;
}
</style>
