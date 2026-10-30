import test from 'node:test';
import assert from 'node:assert/strict';
import {initializePasswordToggles} from '../../public/js/sakira-auth.js';

function fixture() {
    const submitHandlers = [];
    const pageHandlers = [];
    const form = {addEventListener: (event, handler) => submitHandlers.push(handler)};
    const inputs = new Map(['password', 'password_confirmation'].map(id => [id, {type: 'password', value: 'A-typed-password!', form}]));
    const buttons = [...inputs.keys()].map(id => {
        const attributes = {'aria-controls': id};
        const label = {textContent: ''};
        const slash = {hidden: true, style: {}};
        return {
            dataset: {}, hidden: true, handlers: [],
            getAttribute: key => attributes[key],
            setAttribute: (key, value) => {attributes[key] = value;},
            querySelector: selector => selector === '[data-password-label]' ? label : slash,
            addEventListener(event, handler) {this.handlers.push(handler);},
            click() {for (const handler of this.handlers) handler();},
        };
    });
    const root = {
        querySelectorAll: () => buttons,
        getElementById: id => inputs.get(id),
        defaultView: {addEventListener: (event, handler) => pageHandlers.push(handler)},
    };
    initializePasswordToggles(root);
    return {root, inputs, buttons, submitHandlers, pageHandlers};
}

test('revealing and concealing one field preserves credentials and leaves the other masked', () => {
    const {inputs, buttons} = fixture();
    buttons[0].click();
    assert.equal(inputs.get('password').type, 'text');
    assert.equal(inputs.get('password_confirmation').type, 'password');
    assert.equal(inputs.get('password').value, 'A-typed-password!');
    assert.equal(buttons[0].getAttribute('aria-pressed'), 'true');
    buttons[0].click();
    assert.equal(inputs.get('password').type, 'password');
    assert.equal(buttons[0].getAttribute('aria-pressed'), 'false');
    assert.equal(inputs.get('password').value, 'A-typed-password!');
});

test('submission and returning to the page conceal both password fields', () => {
    const {buttons, inputs, submitHandlers, pageHandlers} = fixture();
    for (const button of buttons) button.click();
    for (const handler of submitHandlers) handler();
    assert([...inputs.values()].every(input => input.type === 'password'));
    for (const button of buttons) button.click();
    for (const handler of pageHandlers) handler();
    assert([...inputs.values()].every(input => input.type === 'password'));
    assert([...inputs.values()].every(input => input.value === 'A-typed-password!'));
});

test('initializing twice does not duplicate click behavior', () => {
    const {root, inputs, buttons} = fixture();
    initializePasswordToggles(root);
    buttons[0].click();
    assert.equal(inputs.get('password').type, 'text');
});
