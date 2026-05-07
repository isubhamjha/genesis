const API = 'http://localhost:18080/api';

function genesis() {
  return {
    user: null,
    token: null,
    authMode: 'login',
    authError: '',
    form: { email: '', password: '', name: '' },

    funds: [],
    selected: null,
    watchlist: [],
    watchlistFull: [],
    transactions: [],

    async init() {
      const t = localStorage.getItem('genesis_token');
      const u = localStorage.getItem('genesis_user');
      if (t && u) { this.token = t; this.user = JSON.parse(u); await this.refresh(); }
    },

    async refresh() {
      await Promise.all([this.loadFunds(), this.loadWatchlist(), this.loadTransactions()]);
    },

    async req(path, opts = {}) {
      const headers = { 'Content-Type': 'application/json', ...(opts.headers || {}) };
      if (this.token) headers.Authorization = `Bearer ${this.token}`;
      const res = await fetch(API + path, { ...opts, headers });
      if (!res.ok) throw new Error((await res.json()).error || res.statusText);
      return res.json();
    },

    async auth() {
      this.authError = '';
      const path = this.authMode === 'login' ? '/auth/login' : '/auth/register';
      try {
        const data = await this.req(path, { method: 'POST', body: JSON.stringify(this.form) });
        this.token = data.token;
        this.user = data.user;
        localStorage.setItem('genesis_token', this.token);
        localStorage.setItem('genesis_user', JSON.stringify(this.user));
        await this.refresh();
      } catch (e) {
        this.authError = e.message;
      }
    },

    logout() {
      this.token = null; this.user = null;
      localStorage.removeItem('genesis_token');
      localStorage.removeItem('genesis_user');
    },

    async loadFunds() {
      this.funds = await this.req('/funds');
    },

    async loadFundDetail(id) {
      // KrakenD aggregation: returns fund + AMC inlined.
      this.selected = await this.req(`/funds/${id}/full`);
    },

    async loadWatchlist() {
      try {
        const wl = await this.req('/watchlist');
        this.watchlist = wl.fund_ids || [];
        if (this.watchlist.length) {
          // Hydrate via catalog
          this.watchlistFull = await this.req(`/funds?ids=${this.watchlist.join(',')}`);
        } else {
          this.watchlistFull = [];
        }
      } catch (e) { this.watchlistFull = []; }
    },

    async addToWatchlist(fundId) {
      await this.req(`/watchlist/${fundId}`, { method: 'POST' });
      await this.loadWatchlist();
    },

    async removeFromWatchlist(fundId) {
      await this.req(`/watchlist/${fundId}`, { method: 'DELETE' });
      await this.loadWatchlist();
    },

    async loadTransactions() {
      try { this.transactions = await this.req('/transactions'); }
      catch (e) { this.transactions = []; }
    },

    async invest(fundId) {
      const fund = this.funds.find(f => f.id === fundId);
      const amount = 5000;
      const units = +(amount / (fund?.nav || 100)).toFixed(4);
      await this.req('/transactions', {
        method: 'POST',
        body: JSON.stringify({ fund_id: fundId, type: 'buy', amount, units }),
      });
      await this.loadTransactions();
    },
  };
}
