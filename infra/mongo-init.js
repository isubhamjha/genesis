// Seeds five separate per-service databases, one collection each.

const dbs = ['amc_db', 'fund_db', 'user_db', 'watchlist_db', 'txn_db'];
dbs.forEach((name) => {
  const d = db.getSiblingDB(name);
  d.createUser({ user: 'app', pwd: 'app', roles: [{ role: 'readWrite', db: name }] });
});

// ---------- amc_db ----------
const amcDb = db.getSiblingDB('amc_db');
amcDb.amcs.insertMany([
  { _id: 'amc_hdfc',  name: 'HDFC Asset Management', logo: 'https://placehold.co/80x80/0066cc/fff?text=HDFC',  established: 1999 },
  { _id: 'amc_sbi',   name: 'SBI Mutual Fund',       logo: 'https://placehold.co/80x80/22863a/fff?text=SBI',   established: 1987 },
  { _id: 'amc_icici', name: 'ICICI Prudential AMC',  logo: 'https://placehold.co/80x80/d97706/fff?text=ICICI', established: 1993 },
  { _id: 'amc_axis',  name: 'Axis Mutual Fund',      logo: 'https://placehold.co/80x80/9333ea/fff?text=AXIS',  established: 2009 },
]);
amcDb.amcs.createIndex({ name: 1 });

// ---------- fund_db ----------
const fundDb = db.getSiblingDB('fund_db');
fundDb.funds.insertMany([
  { _id: 'fund_h1', amc_id: 'amc_hdfc',  name: 'HDFC Flexi Cap Fund',        category: 'Equity', nav: 1485.32, returns_1y: 18.4 },
  { _id: 'fund_h2', amc_id: 'amc_hdfc',  name: 'HDFC Mid-Cap Opportunities', category: 'Equity', nav: 178.91,  returns_1y: 27.6 },
  { _id: 'fund_s1', amc_id: 'amc_sbi',   name: 'SBI Bluechip Fund',          category: 'Equity', nav: 84.12,   returns_1y: 14.2 },
  { _id: 'fund_s2', amc_id: 'amc_sbi',   name: 'SBI Magnum Gilt Fund',       category: 'Debt',   nav: 62.05,   returns_1y: 7.1  },
  { _id: 'fund_i1', amc_id: 'amc_icici', name: 'ICICI Prudential Bluechip',  category: 'Equity', nav: 102.44,  returns_1y: 19.0 },
  { _id: 'fund_a1', amc_id: 'amc_axis',  name: 'Axis Long Term Equity',      category: 'ELSS',   nav: 88.77,   returns_1y: 16.8 },
]);
fundDb.funds.createIndex({ amc_id: 1 });
fundDb.funds.createIndex({ category: 1 });

// ---------- user_db ----------
const userDb = db.getSiblingDB('user_db');
userDb.users.createIndex({ email: 1 }, { unique: true });

// ---------- watchlist_db ----------
const wlDb = db.getSiblingDB('watchlist_db');
wlDb.watchlists.createIndex({ user_id: 1 });

// ---------- txn_db ----------
const txnDb = db.getSiblingDB('txn_db');
txnDb.transactions.createIndex({ user_id: 1, created_at: -1 });

print('genesis: 5-db seed complete');
