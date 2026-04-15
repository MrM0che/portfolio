package application.utils;

/**
 * classe immuable permettant l'association de 3 objets
 */
public class Tuple <A,B,C> {
    private A firstObject;
    private B secondObject;
    private C thirdObject;


    public Tuple(A firstObject, B secondObject, C thirdObject) {
        this.firstObject = firstObject;
        this.secondObject = secondObject;
        this.thirdObject = thirdObject;
    }

    public A getFirstObject() {
        return firstObject;
    }

    public B getSecondObject() {
        return secondObject;
    }

    public C getThirdObject() {
        return thirdObject;
    }
}
