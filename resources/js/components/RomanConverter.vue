<template>
    <div class="converter">
        <h2 class="title">Roman Numeral Converter</h2>

        <div class="input-group">
            <label for="number">Enter a number (1–3999):</label>
            <div class="input-row">
                <input
                    id="number"
                    type="number"
                    v-model.number="number"
                    min="1"
                    max="3999"
                    placeholder="e.g. 2025"
                />
                <button @click="handleConvert">Convert</button>
            </div>
            <div v-if="error" class="error-message">{{ error }}</div>
        </div>

        <div class="output" v-if="roman">
            <p><strong>Roman Numeral:</strong> {{ roman }}</p>
        </div>

        <div class="recent" v-if="recent.length">
            <h3>Recent Conversions</h3>
            <ul class="grid-list">
                <li v-for="(item, index) in recent" :key="index" class="grid-row">
                    <span class="cell number">{{ item.integer }}</span>
                    <span class="cell arrow">→</span>
                    <span class="cell roman">{{ item.roman }}</span>
                </li>
            </ul>
        </div>

        <div class="top" v-if="top.length">
            <h3>Top Conversions</h3>
            <ul class="grid-list">
                <li v-for="(item, index) in top" :key="index" class="grid-row">
                    <span class="cell number">{{ item.integer }}</span>
                    <span class="cell arrow">→</span>
                    <span class="cell roman">{{ item.roman }}</span>
                    <span class="cell count">
            <span class="equals">=</span>{{ item.count }} {{ item.count === 1 ? 'Time' : 'Times' }}
          </span>
                </li>
            </ul>
        </div>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    data() {
        return {
            number: null,
            roman: '',
            recent: [],
            top: [],
            error: ''
        };
    },
    methods: {
        handleConvert() {
            if (!this.number || this.number < 1 || this.number > 3999) {
                this.error = 'Please enter a number between 1 and 3999.';
                this.roman = '';
                return;
            }

            this.error = ''; // Clear previous error

            axios.post(`${import.meta.env.VITE_API_URL}convert`, {
                integer: this.number
            }, {
                headers: {
                    'X-Auth-Token': import.meta.env.VITE_API_TOKEN,
                    'Content-Type': 'application/json'
                }
            })
                .then(response => {
                    this.roman = response.data.roman;
                    this.fetchRecent();
                    this.fetchTop();
                })
                .catch(error => {
                    this.error = 'Conversion failed. Please try again.';
                    this.roman = '';
                });
        },

        fetchRecent() {
            axios.get(`${import.meta.env.VITE_API_URL}recent`, {
                headers: {
                    'X-Auth-Token': import.meta.env.VITE_API_TOKEN
                }
            })
                .then(response => {
                    this.recent = response.data.data || response.data;
                })
                .catch(error => {
                    console.error('Failed to fetch recent conversions:', error);
                });
        },

        fetchTop() {
            axios.get(`${import.meta.env.VITE_API_URL}top`, {
                headers: {
                    'X-Auth-Token': import.meta.env.VITE_API_TOKEN
                }
            })
                .then(response => {
                    this.top = response.data.data || response.data;
                })
                .catch(error => {
                    console.error('Failed to fetch top conversions:', error);
                });
        }
    },
    mounted() {
        this.fetchRecent();
        this.fetchTop();
    }
};
</script>

<style scoped>
.converter {
    max-width: 600px;
    margin: 2rem auto;
    padding: 2rem;
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.title {
    text-align: center;
    font-size: 1.75rem;
    font-weight: 600;
    color: #333;
}

.input-group label {
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.input-row {
    display: flex;
    gap: 0.75rem;
}

input {
    flex: 1;
    padding: 0.6rem;
    font-size: 1rem;
    border: 1px solid #ccc;
    border-radius: 6px;
}

button {
    padding: 0.6rem 1rem;
    font-size: 1rem;
    background-color: #0078d4;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    white-space: nowrap;
}

button:hover {
    background-color: #005fa3;
}

.error-message {
    margin-top: 0.5rem;
    color: #d93025;
    font-size: 0.95rem;
    background: #fff0f0;
    padding: 0.5rem;
    border-radius: 4px;
    border: 1px solid #f5c2c7;
}

.output, .recent, .top {
    background: #f9fbfc;
    padding: 1rem;
    border-radius: 6px;
}

h3 {
    margin-bottom: 0.75rem;
    font-size: 1.25rem;
    color: #444;
}

.grid-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.grid-row {
    display: grid;
    grid-template-columns: 80px 30px 120px auto;
    gap: 0.5rem;
    padding: 0.4rem 0;
    font-size: 1rem;
    border-bottom: 1px solid #eee;
    align-items: center;
}

.cell {
    white-space: nowrap;
}

.number {
    font-weight: 600;
    color: #333;
}

.arrow {
    text-align: center;
    color: #888;
}

.roman {
    font-family: 'Courier New', Courier, monospace;
    color: #0078d4;
}

.count {
    text-align: left;
    font-size: 0.95rem;
    color: #666;
}

.equals {
    display: inline-block;
    margin-right: 0.4rem;
}
</style>
