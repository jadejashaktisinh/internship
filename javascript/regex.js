let reg  = /abc/;

console.log(reg.exec("dessabcfgh")[0]);


reg = /[^0-9]+/g

console.log(reg.test("31232kjadl3232ksajdlas"))

console.log("31232kjadl3232ksajdlas".match(reg));

console.log([..."31232kjadl3232ksajdlas".matchAll(reg)]);
console.log("31232kjadl3232ksajdlas".search(reg));
console.log("31232kjadl3232ksajdlas".replace(reg," "));
console.log("31232kjadl3232ksajdlas".replaceAll(reg," "));
console.log("31232kjadl3232ksajdlas".split(reg));
