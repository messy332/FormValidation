// Test password strength display - paste this in browser console on registration page

function testPasswordStrength() {
    console.log('=== PASSWORD STRENGTH TEST ===');
    
    const passwordField = document.getElementById('password');
    if (!passwordField) {
        console.error('❌ Password field not found');
        return;
    }
    
    const testPasswords = [
        { password: 'weak', expected: 'Weak' },
        { password: 'WeakPass', expected: 'Weak' },
        { password: 'WeakPass123', expected: 'Medium' },
        { password: 'StrongPass123!', expected: 'Strong' },
        { password: 'Test123!', expected: 'Strong' }
    ];
    
    console.log('Testing password strength display...');
    
    testPasswords.forEach((test, index) => {
        console.log(`\n--- Test ${index + 1}: "${test.password}" ---`);
        
        // Set password value
        passwordField.value = test.password;
        
        // Trigger password validation
        const inputEvent = new Event('input', { bubbles: true });
        passwordField.dispatchEvent(inputEvent);
        
        // Wait a bit for DOM updates
        setTimeout(() => {
            const strengthEl = document.getElementById('password-strength-feedback');
            if (strengthEl) {
                console.log('Strength element found:', strengthEl.textContent);
                console.log('CSS classes:', strengthEl.className);
                console.log('Display style:', strengthEl.style.display);
                console.log('Visibility:', strengthEl.style.visibility);
            } else {
                console.log('❌ Strength element not found');
            }
        }, 100);
    });
    
    // Test manual password validation
    console.log('\n--- Manual Validation Test ---');
    if (window.Validation) {
        const testPwd = 'Test123!';
        console.log(`Testing password: "${testPwd}"`);
        console.log('Has uppercase:', /[A-Z]/.test(testPwd));
        console.log('Has lowercase:', /[a-z]/.test(testPwd));
        console.log('Has digit:', /\d/.test(testPwd));
        console.log('Has special:', /[\W_]/.test(testPwd));
        console.log('Length 8-20:', testPwd.length >= 8 && testPwd.length <= 20);
    }
    
    // Final test with strong password
    setTimeout(() => {
        console.log('\n--- Final Test ---');
        passwordField.value = 'TestPass123!';
        passwordField.dispatchEvent(new Event('input', { bubbles: true }));
        
        setTimeout(() => {
            const strengthEl = document.getElementById('password-strength-feedback');
            if (strengthEl && strengthEl.textContent) {
                console.log('✅ Password strength display working!');
                console.log('Final display:', strengthEl.textContent);
            } else {
                console.log('❌ Password strength display not working');
                console.log('Strength element:', strengthEl);
            }
        }, 200);
    }, 1000);
}

// Run the test
testPasswordStrength();