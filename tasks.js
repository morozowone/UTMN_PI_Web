// Задание 1
function pickPropArray(array, property) {
    return array
        .filter(item => item.hasOwnProperty(property))
        .map(item => item[property]);
}

const students = [
    { name: 'Павел', age: 20 },
    { name: 'Иван', age: 20 },
    { name: 'Эдем', age: 20 },
    { name: 'Денис', age: 20 },
    { name: 'Виктория', age: 20 },
    { age: 40 },
]

const result = pickPropArray(students, 'name')
console.log('Задание 1:', result)
// [ 'Павел', 'Иван', 'Эдем', 'Денис', 'Виктория' ]

// Задание 2
function createCounter() {
    let count = 0;
    
    return function () {
        count++;
        console.log(count);
        return count;
    }
}

console.log('\nЗадание 2:');
const counter1 = createCounter()
counter1() // 1
counter1() // 2

const counter2 = createCounter()
counter2() // 1
counter2() // 2

// Задание 3
function spinWords(str) {
    return str
        .split(' ')
        .map(word => {
            if (word.length >= 5) {
                return word.split('').reverse().join('');
            }
            return word;
        })
        .join(' ');
}

console.log('\nЗадание 3:');
const result1 = spinWords("Привет от Legacy");
console.log(result1); // тевирП от усадеL

const result2 = spinWords("This is a test");
console.log(result2); // This is a test

// Задание 4*
function findTwoSum(nums, target) {
    const numMap = new Map();
    
    for (let i = 0; i < nums.length; i++) {
        const complement = target - nums[i];
        
        if (numMap.has(complement)) {
            return [numMap.get(complement), i];
        }
        
        numMap.set(nums[i], i);
    }
    
    return [];
}

console.log('\nЗадание 4*:');
console.log(findTwoSum([2, 7, 11, 15], 9)); // [0, 1]

// Задание 5*
function longestCommonPrefix(strs) {
    if (!strs || strs.length === 0) {
        return "";
    }
    
    // Находим самую короткую строку для сравнения
    let prefix = strs[0];
    
    for (let i = 1; i < strs.length; i++) {
        while (strs[i].indexOf(prefix) !== 0) {
            prefix = prefix.substring(0, prefix.length - 1);
            if (prefix.length < 2) {
                return "";
            }
        }
    }
    
    return prefix.length >= 2 ? prefix : "";
}

console.log('\nЗадание 5*:');
console.log(longestCommonPrefix(["цветок", "поток", "хлопок"])); // "ок"
console.log(longestCommonPrefix(["собака", "голочная машина", "машина"])); // ""
console.log(longestCommonPrefix(["привет", "приветствие", "привередливый"])); // "прив"